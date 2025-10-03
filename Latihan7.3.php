<?php
//Encapsulation (hak akses protected)
class manusia{
  //properties (encapsulation)
  protected $nama="Ardi";
  var $kelas = "SI 2";

  //method manusia
  protected function nama () {
    return "Nama :" .$this->nama;
  }
  public function tampilkan_nama(){
    return $this->nama();
  }

  protected function tampilkan_kelas(){
  //public function tampilkan_kelas(){
    return "Kelas :" .$this->kelas;
  }
}
//instansiasi class manusia
$manusia = new manusia();

//memanggil method tampilkan_nama dari class manusia
echo $manusia->tampilkan_nama() . "<br />";
echo $manusia->tampilkan_kelas();
?> 