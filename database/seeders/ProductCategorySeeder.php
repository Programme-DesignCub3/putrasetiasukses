<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Database\Seeders\Concerns\SeedsWithAssets;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    use SeedsWithAssets;

    public function run(): void
    {
        $categories = [
            ['file' => 'PRODUK/BESI AS BULAT.jpg', 'name' => ['en' => 'Wire Rod', 'id' => 'Kawat Baja', 'zh' => '线材']],
            ['file' => 'PRODUK/H-BEAM.jpg', 'name' => ['en' => 'H-Beam', 'id' => 'H-Beam', 'zh' => 'H型钢']],
            ['file' => 'PRODUK/SIKU.jpg', 'name' => ['en' => 'Angle Bar', 'id' => 'Siku', 'zh' => '角钢']],
            ['file' => 'PRODUK/PLAT STRIP.png', 'name' => ['en' => 'Flat Bar', 'id' => 'Flat Bar', 'zh' => '扁钢']],
            ['file' => 'PRODUK/PLAT GALVANIL.jpg', 'name' => ['en' => 'Galvanized Sheet', 'id' => 'Pelvel Galvalum', 'zh' => '镀锌板']],
            ['file' => 'PRODUK/WIREMESH.jpg', 'name' => ['en' => 'Wire Mesh', 'id' => 'Wire Mesh', 'zh' => '钢丝网']],
            ['file' => 'PRODUK/CNP.webp', 'name' => ['en' => 'C-Channel', 'id' => 'CNP', 'zh' => 'C型钢']],
            ['file' => 'PRODUK/BESI AS BULAT.jpg', 'name' => ['en' => 'Bolt & Nut', 'id' => 'Baut & Mur', 'zh' => '螺栓螺母']],
            ['file' => 'PRODUK/WF.jpg', 'name' => ['en' => 'I-Beam', 'id' => 'IWF', 'zh' => 'I型钢']],
            ['file' => 'PRODUK/PLAT SS400.jpg', 'name' => ['en' => 'Sheet Pile', 'id' => 'Sheet Pile', 'zh' => '钢板桩']],
            ['file' => 'PRODUK/PIPA HITAM.jpg', 'name' => ['en' => 'Tube & Pipe', 'id' => 'Tube & Pipa', 'zh' => '管材']],
            ['file' => 'PRODUK/COIL GALVALUME.jpg', 'name' => ['en' => 'Coil & Sheet', 'id' => 'Coil & Plat', 'zh' => '卷板']],
            ['file' => 'PRODUK/PLAT BORDES.jpg', 'name' => ['en' => 'Checkered Plate', 'id' => 'Plat Bordes', 'zh' => '花纹板']],
            ['file' => 'PRODUK/PLAT HITAM.jpg', 'name' => ['en' => 'Empty Barrel', 'id' => 'Tong Kosong', 'zh' => '空桶']],
            ['file' => 'PRODUK/EXPANDED METAL.jpg', 'name' => ['en' => 'Steel Fence', 'id' => 'Pagar Baja', 'zh' => '钢围栏']],
        ];

        foreach ($categories as $data) {
            $category = ProductCategory::updateOrCreate(
                ['slug' => \Str::slug($data['name']['id'])],
                [
                    'name' => $data['name'],
                    'is_active' => true,
                ],
            );

            if ($category->getMedia(ProductCategory::ImageCollection)->isNotEmpty()) {
                continue;
            }

            $path = $this->resolveAssetPath($data['file']);

            if ($path !== null) {
                $category
                    ->addMedia($path)
                    ->preservingOriginal()
                    ->toMediaCollection(ProductCategory::ImageCollection);
            }
        }
    }
}
