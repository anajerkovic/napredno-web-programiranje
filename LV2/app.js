const express = require('express');
const multer = require('multer');
const crypto = require('crypto');
const fs = require('fs');
const path = require('path');
const xml2js = require('xml2js');

const app = express();
app.set('view engine', 'ejs');
app.use(express.static(path.join(__dirname, 'public')));

const UPLOAD_DIR = path.join(__dirname, 'uploads');
fs.mkdirSync(UPLOAD_DIR, { recursive: true });

// ---------- Kriptiranje (Zadatak 2) ----------
// U praksi ključ ide u env varijablu, nikad u kod.
const PASSPHRASE = process.env.ENC_SECRET || 'promijeni-me-u-env';
const KEY = crypto.scryptSync(PASSPHRASE, 'lv2-fixed-salt', 32);

function encrypt(buffer) {
  const iv = crypto.randomBytes(12);
  const cipher = crypto.createCipheriv('aes-256-gcm', KEY, iv);
  const enc = Buffer.concat([cipher.update(buffer), cipher.final()]);
  return Buffer.concat([iv, cipher.getAuthTag(), enc]);
}

function decrypt(buffer) {
  const iv = buffer.subarray(0, 12);
  const tag = buffer.subarray(12, 28);
  const data = buffer.subarray(28);
  const decipher = crypto.createDecipheriv('aes-256-gcm', KEY, iv);
  decipher.setAuthTag(tag);
  return Buffer.concat([decipher.update(data), decipher.final()]);
}

const MIME = {
  '.pdf': 'application/pdf',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.png': 'image/png',
};

const upload = multer({
  storage: multer.memoryStorage(), // plaintext ne dira disk
  limits: { fileSize: 10 * 1024 * 1024 },
  fileFilter: (req, file, cb) => {
    const ext = path.extname(file.originalname).toLowerCase();
    const ok = MIME[ext] && Object.values(MIME).includes(file.mimetype);
    cb(ok ? null : new Error('Dozvoljeni su samo pdf, jpeg i png.'), ok);
  },
});

app.get('/', (req, res) => res.redirect('/upload'));

app.get('/upload', (req, res) => {
  res.render('upload', { message: null });
});

app.post('/upload', (req, res) => {
  upload.single('document')(req, res, (err) => {
    if (err) return res.status(400).render('upload', { message: err.message });
    if (!req.file) return res.status(400).render('upload', { message: 'Odaberi datoteku.' });

    // originalno ime sanitiziramo i dodajemo timestamp; na disku je samo .enc
    const safe = path.basename(req.file.originalname).replace(/[^\w.\-]/g, '_');
    const stored = `${Date.now()}-${safe}.enc`;

    fs.writeFileSync(path.join(UPLOAD_DIR, stored), encrypt(req.file.buffer));
    res.render('upload', { message: `Datoteka "${safe}" je kriptirana i spremljena.` });
  });
});

// dohvati sve kriptirane dokumente i prikaži linkove za preuzimanje
app.get('/documents', (req, res) => {
  const files = fs.readdirSync(UPLOAD_DIR)
    .filter((f) => f.endsWith('.enc'))
    .map((f) => ({
      stored: f,
      // ime koje korisnik vidi: bez timestampa i .enc
      name: f.replace(/^\d+-/, '').replace(/\.enc$/, ''),
    }));
  res.render('documents', { files });
});

// dekriptiranje pri preuzimanju
app.get('/download/:file', (req, res) => {
  const stored = path.basename(req.params.file); // sprječava path traversal
  const full = path.join(UPLOAD_DIR, stored);
  if (!stored.endsWith('.enc') || !fs.existsSync(full)) {
    return res.status(404).send('Dokument ne postoji.');
  }

  try {
    const plain = decrypt(fs.readFileSync(full));
    const name = stored.replace(/^\d+-/, '').replace(/\.enc$/, '');
    const ext = path.extname(name).toLowerCase();
    res.setHeader('Content-Type', MIME[ext] || 'application/octet-stream');
    res.setHeader('Content-Disposition', `attachment; filename="${name}"`);
    res.send(plain);
  } catch {
    res.status(500).send('Dekriptiranje nije uspjelo (pogrešan ključ ili oštećena datoteka).');
  }
});

// ---------- XML parsiranje (Zadatak 3) ----------
app.get('/profiles', async (req, res) => {
  try {
    const xml = fs.readFileSync(path.join(__dirname, 'data', 'LV2.xml'), 'utf8');
    const result = await xml2js.parseStringPromise(xml, {
      explicitArray: false,
      trim: true,
    });

    let records = result.dataset.record;
    if (!Array.isArray(records)) records = [records]; // ako je samo jedan zapis

    const people = records.map((r) => ({
      id: r.id,
      ime: r.ime,
      prezime: r.prezime,
      email: r.email,
      spol: r.spol,
      slika: r.slika,
      zivotopis: r.zivotopis,
    }));

    res.render('profiles', { people });
  } catch (e) {
    res.status(500).send('Greška pri parsiranju XML-a: ' + e.message);
  }
});

app.listen(3000, () => console.log('http://localhost:3000'));