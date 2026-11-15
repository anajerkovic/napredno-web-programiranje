// node backup.js
const fs = require('fs');
const path = require('path');
const zlib = require('zlib');
const { pipeline } = require('stream/promises');
const pool = require('./db');

function sqlValue(v) {
  if (v === null || v === undefined) return 'NULL';
  if (v instanceof Date) return `'${v.toISOString()}'`;
  if (typeof v === 'object') v = JSON.stringify(v);
  return `'${String(v).replace(/'/g, "''")}'`;
}

async function backup() {
  fs.mkdirSync('backups', { recursive: true });
  const stamp = new Date().toISOString().replace(/[:.]/g, '-');
  const txtPath = path.join('backups', `backup-${stamp}.txt`);
  const gzPath = `${txtPath}.gz`;

  const { rows: tables } = await pool.query(
    `SELECT table_name FROM information_schema.tables
     WHERE table_schema = 'public' AND table_type = 'BASE TABLE'
     ORDER BY table_name`
  );

  const out = fs.createWriteStream(txtPath, { encoding: 'utf8' });

  for (const { table_name } of tables) {
    const { rows } = await pool.query(`SELECT * FROM "${table_name}"`);
    if (rows.length === 0) continue;

    const cols = Object.keys(rows[0]);
    const colList = cols.join(', ');

    for (const row of rows) {
      const values = cols.map((c) => sqlValue(row[c])).join(', ');
      out.write(`INSERT INTO ${table_name} (${colList})\nVALUES (${values});\n`);
    }
  }

  await new Promise((res, rej) => out.end((err) => (err ? rej(err) : res())));

  // sažimanje .txt datoteke
  await pipeline(
    fs.createReadStream(txtPath),
    zlib.createGzip({ level: 9 }),
    fs.createWriteStream(gzPath)
  );

  console.log(`Backup: ${txtPath}`);
  console.log(`Sažeto: ${gzPath}`);
  await pool.end();
}

backup().catch((e) => {
  console.error(e);
  process.exit(1);
});