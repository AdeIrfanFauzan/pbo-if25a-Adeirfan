<?php

require_once('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;


$produk = new jasa();

$produk->setkode('p0001')
       ->setNama('laptop')
       ->setHarga(1000000)
       ->setStok(5);

echo "Produk: " . $produk->getNama() . "<br>";
echo "Harga: " . $produk->getHarga() . "<br>";
echo "Stok: " . $produk-> getStok() . "<br>";
echo "Pajak: " . $produk->pajak() . "%" . "<br>  ";
echo "<br>";
echo "Total harga setelah pajak: Rp." . $produk->total();
echo "<br>";
echo "Metode pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br>";
echo "Metode pembayaran: ". $produk->payment(new Qris());

?>