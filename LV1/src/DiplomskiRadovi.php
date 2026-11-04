<?php
class DiplomskiRadovi implements iRadovi
{
    public $naziv_rada;
    public $tekst_rada;
    public $link_rada;
    public $oib_tvrtke;

    public function create(array $data)
    {
        $this->naziv_rada = $data['naziv_rada'] ?? '';
        $this->tekst_rada = $data['tekst_rada'] ?? '';
        $this->link_rada  = $data['link_rada']  ?? '';
        $this->oib_tvrtke = $data['oib_tvrtke'] ?? '';
        return $this;
    }

    public function save()
    {
        $stmt = Database::connection()->prepare(
            'INSERT IGNORE INTO diplomski_radovi (naziv_rada, tekst_rada, link_rada, oib_tvrtke)
             VALUES (:naziv, :tekst, :link, :oib)'
        );

        return $stmt->execute([
            ':naziv' => $this->naziv_rada,
            ':tekst' => $this->tekst_rada,
            ':link'  => $this->link_rada,
            ':oib'   => $this->oib_tvrtke,
        ]);
    }

    public function read()
    {
        return Database::connection()
            ->query('SELECT * FROM diplomski_radovi ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}