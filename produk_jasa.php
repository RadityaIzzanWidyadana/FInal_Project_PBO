<?php
require_once('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\qris;

//object
$produk = new Jasa();

$produk ->setKode('P001')
        ->setNama('Laptop')
        ->setHarga(10000000)
        ->setStok(10);


echo "Produk: ". $produk->getNama();
echo "<br/>";

echo "Harga: ". $produk->getHarga();
echo "<br/>";

echo "Stok: ". $produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak(). "%";
echo "<br/>";

echo "Total Harga: Rp". $produk->total();
echo "<br/>";
echo "metode pembayaran " . $produk->payment(new VirtualAccount());
echo "<br/>";
echo "metode pembayaran " . $produk->payment(new qris());