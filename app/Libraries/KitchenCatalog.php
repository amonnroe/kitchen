<?php

namespace App\Libraries;

use App\Models\ProductModel;

class KitchenCatalog
{
    public static function categories(): array
    {
        return [
            ['slug' => 'espresso', 'name' => 'Mesin Kopi & Barista', 'short' => 'Kopi & Bar', 'icon' => 'coffee'],
            ['slug' => 'cooking', 'name' => 'Kompor & Heavy Cooking', 'short' => 'Heavy Cooking', 'icon' => 'flame'],
            ['slug' => 'stainless', 'name' => 'Stainless Prep & Table', 'short' => 'Stainless Prep', 'icon' => 'table'],
            ['slug' => 'chiller', 'name' => 'Chiller & Freezer', 'short' => 'Pendingin', 'icon' => 'snowflake'],
            ['slug' => 'bakery', 'name' => 'Mesin Bakery & Oven', 'short' => 'Bakery', 'icon' => 'microwave'],
            ['slug' => 'utensils', 'name' => 'Pisau & Peralatan Dapur', 'short' => 'Peralatan', 'icon' => 'utensils'],
        ];
    }

    public static function categoryName(string $slug): string
    {
        foreach (self::categories() as $cat) {
            if ($cat['slug'] === $slug) {
                return $cat['name'];
            }
        }
        return ucfirst($slug);
    }

    public static function mapRow(array $row): array
    {
        $price = (int) ($row['harga'] ?? 0);
        $wholesale = (int) ($row['harga_grosir'] ?? $price);
        if ($wholesale <= 0) {
            $wholesale = $price;
        }

        return [
            'id' => (int) $row['id'],
            'sku' => (string) $row['kode_sku'],
            'category' => (string) $row['kategori'],
            'category_name' => self::categoryName((string) $row['kategori']),
            'name' => (string) $row['nama_produk'],
            'desc' => (string) ($row['deskripsi'] ?? ''),
            'price' => $price,
            'wholesale_min' => max(1, (int) ($row['min_grosir'] ?? 2)),
            'wholesale_price' => $wholesale,
            'stock' => (int) ($row['stok'] ?? 0),
            'badge' => (string) ($row['badge'] ?? 'READY STOCK'),
            'engrave_ready' => (bool) ($row['siap_grafir'] ?? false),
            'rating' => '4.9',
            'reviews' => 24,
            'warranty' => (string) ($row['garansi'] ?? '1 Tahun Garansi Resmi'),
            'img' => self::imageUrl((string) ($row['gambar'] ?? '')),
            'gallery' => [
                ['label' => 'Utama', 'img' => self::imageUrl((string) ($row['gambar'] ?? ''))],
            ],
            'specs' => [
                'SKU' => (string) $row['kode_sku'],
                'Kategori' => self::categoryName((string) $row['kategori']),
                'Stok Tersedia' => (int) ($row['stok'] ?? 0) . ' unit',
                'Garansi' => (string) ($row['garansi'] ?? '1 Tahun Garansi Resmi'),
            ],
        ];
    }

    public static function products(): array
    {
        $rows = (new ProductModel())->orderBy('id', 'ASC')->findAll();
        return array_map([self::class, 'mapRow'], $rows);
    }

    public static function findProduct(string $sku): ?array
    {
        $row = (new ProductModel())->where('kode_sku', strtoupper(trim($sku)))->first();
        return $row ? self::mapRow($row) : null;
    }

    public static function filterProducts(?string $category = null, ?string $query = null, ?string $sort = null): array
    {
        $model = new ProductModel();

        if ($category !== null && trim($category) !== '') {
            $model->where('kategori', strtolower(trim($category)));
        }

        if ($query !== null && trim($query) !== '') {
            $q = trim($query);
            $model->groupStart()
                ->like('nama_produk', $q)
                ->orLike('kode_sku', $q)
                ->orLike('deskripsi', $q)
                ->orLike('kategori', $q)
                ->groupEnd();
        }

        if ($sort === 'termurah') {
            $model->orderBy('harga', 'ASC');
        } elseif ($sort === 'termahal') {
            $model->orderBy('harga', 'DESC');
        } else {
            $model->orderBy('id', 'ASC');
        }

        return array_map([self::class, 'mapRow'], $model->findAll());
    }

    public static function imageUrl(string $path): string
    {
        $path = trim($path);
        if ($path === '') {
            return 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80';
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return base_url(ltrim($path, '/'));
    }

    public static function formatRupiah(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    public static function unitPrice(array $product, int $qty): int
    {
        if ($qty >= ($product['wholesale_min'] ?? PHP_INT_MAX)) {
            return (int) $product['wholesale_price'];
        }
        return (int) $product['price'];
    }
}
