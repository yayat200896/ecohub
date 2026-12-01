<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create(['name'=>'Sepatu Eco 1','type'=>'tokopedia','price'=>250000,'stock'=>100,'description'=>'Produk B2C Tokopedia']);
        Product::create(['name'=>'Kopi B2B Karungan','type'=>'mbizmarket','price'=>1500000,'stock'=>50,'description'=>'Produk B2B Mbizmarket']);
        Product::create(['name'=>'Toko Multi Vendor','type'=>'marketplace','price'=>500000,'stock'=>10,'description'=>'Model Marketplace']);
        Product::create(['name'=>'Dropship Tanpa Stok','type'=>'dropship','price'=>0,'stock'=>999,'description'=>'Model Dropship']);
        Product::create(['name'=>'Langganan Eco Premium','type'=>'subscription','price'=>99000,'stock'=>1000,'description'=>'Model Subscription']);
    }
}