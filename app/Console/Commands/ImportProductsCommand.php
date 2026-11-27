<?php

namespace App\Console\Commands;

use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductImage;
use App\Models\Shared\ProductVariant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportProductsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:import {file : Path to the CSV file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import products and variants from a CSV file (category, name, size_label, hsn, mrp, stock, description)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filePath = $this->argument('file');

        if (!file_exists($filePath) || !is_readable($filePath)) {
            $this->error("File not found or unreadable: {$filePath}");
            return Command::FAILURE;
        }

        $this->info("Opening CSV file: {$filePath}");

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            $this->error("Unable to open stream for {$filePath}");
            return Command::FAILURE;
        }

        // Read header row
        $rawHeader = fgetcsv($handle);
        if (!$rawHeader) {
            $this->error("CSV file is empty.");
            fclose($handle);
            return Command::FAILURE;
        }

        // Normalize header keys: trim, lowercase, remove quotes
        $header = array_map(function ($col) {
            return strtolower(trim(str_replace(['"', "'", "\xEF\xBB\xBF"], '', $col)));
        }, $rawHeader);

        $requiredCols = ['category', 'name', 'size_label', 'mrp'];
        foreach ($requiredCols as $req) {
            if (!in_array($req, $header)) {
                $this->error("Missing required column in CSV header: '{$req}'");
                $this->line("Found columns: " . implode(', ', $header));
                fclose($handle);
                return Command::FAILURE;
            }
        }

        $rowNum = 1;
        $createdProducts = 0;
        $updatedProducts = 0;
        $createdVariants = 0;
        $updatedVariants = 0;
        $errors = [];

        $this->output->progressStart();

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;

            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            }

            $data = array_combine(array_slice($header, 0, count($row)), array_slice($row, 0, count($header)));

            $catName = trim($data['category'] ?? '');
            $prodName = trim($data['name'] ?? '');
            $sizeLabel = trim($data['size_label'] ?? 'Standard');
            $hsn = trim($data['hsn'] ?? '');
            $mrp = (float) filter_var($data['mrp'] ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $stock = (int) filter_var($data['stock'] ?? 0, FILTER_SANITIZE_NUMBER_INT);
            $description = trim($data['description'] ?? '');

            if (empty($prodName) || empty($catName) || $mrp <= 0) {
                $errors[] = "Row {$rowNum}: Missing product name, category or valid MRP ({$mrp}).";
                continue;
            }

            try {
                DB::transaction(function () use (
                    $catName, $prodName, $sizeLabel, $hsn, $mrp, $stock, $description,
                    &$createdProducts, &$updatedProducts, &$createdVariants, &$updatedVariants
                ) {
                    // 1. Resolve or create Category
                    $catSlug = Str::slug($catName);
                    $category = Category::where('slug', $catSlug)
                        ->orWhere('name', $catName)
                        ->first();

                    if (!$category) {
                        $category = Category::create([
                            'name' => $catName,
                            'slug' => $catSlug,
                            'is_active' => true,
                            'sort_order' => 50,
                        ]);
                    }

                    // 2. Resolve or create Product
                    $prodSlug = Str::slug($prodName);
                    $product = Product::where('slug', $prodSlug)
                        ->orWhere('name', $prodName)
                        ->first();

                    if (!$product) {
                        $product = Product::create([
                            'category_id' => $category->id,
                            'name' => $prodName,
                            'slug' => $prodSlug,
                            'short_description' => Str::limit($description, 200),
                            'description' => $description,
                            'hsn_code' => $hsn ?: null,
                            'mrp' => $mrp,
                            'sku' => 'GGL-' . strtoupper(Str::random(6)),
                            'status' => 'active',
                            'meta_title' => "{$prodName} | Golden Green Leaf",
                            'meta_description' => Str::limit($description, 155),
                        ]);

                        // Add default placeholder image
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => 'images/products/placeholder.svg',
                            'sort_order' => 0,
                            'is_primary' => true,
                            'alt_text' => $product->name,
                        ]);

                        $createdProducts++;
                    } else {
                        // Update existing product attributes if needed
                        $product->update([
                            'category_id' => $category->id,
                            'description' => $description ?: $product->description,
                            'hsn_code' => $hsn ?: $product->hsn_code,
                        ]);
                        $updatedProducts++;
                    }

                    // 3. Resolve or create Variant
                    $variant = ProductVariant::where('product_id', $product->id)
                        ->where('label', $sizeLabel)
                        ->first();

                    $vSku = $product->sku . '-' . strtoupper(Str::slug($sizeLabel));

                    if (!$variant) {
                        $isFirst = $product->variants()->count() === 0;
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'label' => $sizeLabel,
                            'sku' => $vSku,
                            'price' => $mrp,
                            'stock' => $stock,
                            'is_default' => $isFirst,
                        ]);
                        $createdVariants++;
                    } else {
                        $variant->update([
                            'price' => $mrp,
                            'stock' => $stock,
                        ]);
                        $updatedVariants++;
                    }
                });
            } catch (\Throwable $e) {
                $errors[] = "Row {$rowNum} ('{$prodName}'): " . $e->getMessage();
            }

            $this->output->progressAdvance();
        }

        $this->output->progressFinish();
        fclose($handle);

        $this->newLine();
        $this->info("=== Products Import Summary ===");
        $this->table(
            ['Metric', 'Count'],
            [
                ['New Products Created', $createdProducts],
                ['Existing Products Updated', $updatedProducts],
                ['New Variants Created', $createdVariants],
                ['Existing Variants Updated', $updatedVariants],
                ['Total Rows Processed', $rowNum - 1],
            ]
        );

        if (!empty($errors)) {
            $this->warn("\nEncountered " . count($errors) . " error(s):");
            foreach ($errors as $err) {
                $this->line(" - {$err}");
            }
        } else {
            $this->info("\nAll items imported successfully without errors!");
        }

        return Command::SUCCESS;
    }
}
