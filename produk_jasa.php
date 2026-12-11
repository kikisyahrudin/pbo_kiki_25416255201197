<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');


use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

$produk = new Jasa();

$produk->setkode('P0001')
       ->setnama('Laptop')
       ->setharga('10000000')
       ->setstok(5);

echo "Produk: " . $produk->getNama()  . "<br>";
echo "Harga: " . $produk->getHarga() . "<br>";
echo "Stok: " . $produk-> getStok(). "<br>";
echo "Pajak: " . $produk->pajak() . "%" ."<br>";
echo "<br>";
echo "Total harga setelah pajak: Rp." . $produk->total();
echo "<br/>";
echo "metode pembayaran: " . $produk->payment(new VirtualAccount());
echo "<br>";
echo "metode pembayaran: " . $produk->payment(new Qris());

?>