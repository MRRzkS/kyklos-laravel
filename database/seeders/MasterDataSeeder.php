<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

/**
 * A small, realistic starting set so the transaction forms have something to
 * select on a fresh installation.
 */
class MasterDataSeeder extends Seeder
{
    private const VENDORS = [
        ['vendor_name' => 'PT Sinar Logistik', 'contact_person' => 'Andi Prasetyo', 'phone' => '021-5540221', 'email' => 'sales@sinarlogistik.co.id', 'address' => 'Jl. Gatot Subroto No. 12, Jakarta Selatan'],
        ['vendor_name' => 'CV Mitra Kertas', 'contact_person' => 'Rina Wijaya', 'phone' => '022-7712008', 'email' => 'order@mitrakertas.co.id', 'address' => 'Jl. Soekarno Hatta No. 88, Bandung'],
        ['vendor_name' => 'PT Baja Nusantara', 'contact_person' => 'Hendra Gunawan', 'phone' => '031-8842190', 'email' => 'procurement@bajanusantara.co.id', 'address' => 'Kawasan Industri Rungkut, Surabaya'],
    ];

    private const CUSTOMERS = [
        ['customer_name' => 'Toko Anugerah Jaya', 'contact_person' => 'Budi Santoso', 'phone' => '0812-3344-5566', 'email' => 'anugerahjaya@gmail.com', 'address' => 'Jl. Merdeka No. 45, Semarang'],
        ['customer_name' => 'PT Cahaya Konstruksi', 'contact_person' => 'Siti Rahmawati', 'phone' => '021-2298110', 'email' => 'purchasing@cahayakonstruksi.co.id', 'address' => 'Jl. TB Simatupang No. 7, Jakarta Selatan'],
        ['customer_name' => 'UD Berkah Mandiri', 'contact_person' => 'Joko Susilo', 'phone' => '0857-2211-9080', 'email' => 'berkahmandiri@yahoo.com', 'address' => 'Jl. Diponegoro No. 21, Yogyakarta'],
    ];

    private const ITEMS = [
        ['sku' => 'KRT-A4-80', 'item_name' => 'Kertas A4 80 gram', 'unit' => 'rim', 'purchase_price' => 48000, 'selling_price' => 59000],
        ['sku' => 'TNT-BLK-12', 'item_name' => 'Tinta Printer Hitam 100 ml', 'unit' => 'botol', 'purchase_price' => 72000, 'selling_price' => 95000],
        ['sku' => 'BSI-HOL-40', 'item_name' => 'Besi Hollow 4x4 cm', 'unit' => 'batang', 'purchase_price' => 115000, 'selling_price' => 142000],
        ['sku' => 'SMN-PCC-50', 'item_name' => 'Semen PCC 50 kg', 'unit' => 'sak', 'purchase_price' => 63000, 'selling_price' => 78000],
        ['sku' => 'KBL-NYM-3X', 'item_name' => 'Kabel NYM 3x2.5 mm', 'unit' => 'meter', 'purchase_price' => 18500, 'selling_price' => 24000],
    ];

    public function run(): void
    {
        foreach (self::VENDORS as $vendor) {
            Vendor::updateOrCreate(['vendor_name' => $vendor['vendor_name']], $vendor);
        }

        foreach (self::CUSTOMERS as $customer) {
            Customer::updateOrCreate(['customer_name' => $customer['customer_name']], $customer);
        }

        foreach (self::ITEMS as $item) {
            Item::updateOrCreate(['sku' => $item['sku']], $item);
        }
    }
}
