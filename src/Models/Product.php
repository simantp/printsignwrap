<?php
namespace App\Models;

use App\Core\Database;
use PDO;
use Exception;

class Product
{
    // Retrieve products with filtering, search, and sorting
    public static function getAll(array $filters = []): array
    {
        $db = Database::getConnection();
        
        $sql = "SELECT p.*, pi.image_path as image 
                FROM products p
                LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                WHERE 1=1";
        $params = [];

        // Apply Category filter (support both 'category' and 'category_id')
        $catFilter = $filters['category'] ?? $filters['category_id'] ?? null;
        if (!empty($catFilter)) {
            $sql .= " AND p.category_id = :category";
            $params['category'] = $catFilter;
        }

        // Apply Category Name filter (useful for catalog matches)
        if (!empty($filters['category_name'])) {
            $sql .= " AND p.category_id IN (SELECT id FROM categories WHERE name = :cat_name)";
            $params['cat_name'] = $filters['category_name'];
        }

        // Apply Status filter
        if (isset($filters['active'])) {
            $sql .= " AND p.active = :active";
            $params['active'] = (int)$filters['active'];
        }

        // Apply Search filter
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.summary LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        // Apply Featured filter
        if (isset($filters['featured'])) {
            $sql .= " AND p.featured = :featured";
            $params['featured'] = (int)$filters['featured'];
        }

        // Sorting
        $allowedSort = ['created_at', 'price', 'name'];
        $sort = in_array($filters['sort'] ?? '', $allowedSort) ? $filters['sort'] : 'created_at';
        $order = strtoupper($filters['order'] ?? '') === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY p.{$sort} {$order}";

        // Pagination
        if (isset($filters['limit'])) {
            $limit = (int)$filters['limit'];
            $offset = (int)($filters['offset'] ?? 0);
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Retrieve total count of products with filtering and search
    public static function getCount(array $filters = []): int
    {
        $db = Database::getConnection();
        
        $sql = "SELECT COUNT(*) FROM products p WHERE 1=1";
        $params = [];

        // Apply Category filter
        if (!empty($filters['category'])) {
            $sql .= " AND p.category_id = :category";
            $params['category'] = $filters['category'];
        }

        // Apply Category Name filter
        if (!empty($filters['category_name'])) {
            $sql .= " AND p.category_id IN (SELECT id FROM categories WHERE name = :cat_name)";
            $params['cat_name'] = $filters['category_name'];
        }

        // Apply Status filter
        if (isset($filters['active'])) {
            $sql .= " AND p.active = :active";
            $params['active'] = (int)$filters['active'];
        }

        // Apply Search filter
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.sku LIKE :search OR p.summary LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        // Apply Featured filter
        if (isset($filters['featured'])) {
            $sql .= " AND p.featured = :featured";
            $params['featured'] = (int)$filters['featured'];
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    // Retrieve single product with full specifications, parameters and image gallery
    public static function get(string $id): ?array
    {
        $db = Database::getConnection();
        
        $stmt = $db->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $prod = $stmt->fetch();

        if (!$prod) return null;

        // Fetch specs bullet list
        $stmtSpecs = $db->prepare("SELECT feature_text FROM product_specs WHERE product_id = :id");
        $stmtSpecs->execute(['id' => $id]);
        $prod['specs'] = $stmtSpecs->fetchAll(PDO::FETCH_COLUMN);

        // Fetch technical specifications parameters table
        $stmtDetails = $db->prepare("SELECT parameter_name, parameter_value FROM product_details WHERE product_id = :id");
        $stmtDetails->execute(['id' => $id]);
        $details = $stmtDetails->fetchAll();
        $prod['table'] = [];
        foreach ($details as $row) {
            $prod['table'][$row['parameter_name']] = $row['parameter_value'];
        }

        // Fetch image gallery
        $stmtImages = $db->prepare("SELECT image_path, is_primary FROM product_images WHERE product_id = :id ORDER BY is_primary DESC, id ASC");
        $stmtImages->execute(['id' => $id]);
        $images = $stmtImages->fetchAll();
        
        $prod['gallery'] = [];
        $prod['image'] = '';
        foreach ($images as $img) {
            $prod['gallery'][] = $img['image_path'];
            if ($img['is_primary']) {
                $prod['image'] = $img['image_path'];
            }
        }
        
        // Fallback: If no primary image set, use first gallery image
        if (empty($prod['image']) && !empty($prod['gallery'])) {
            $prod['image'] = $prod['gallery'][0];
        }

        return $prod;
    }

    // Save product (uses transactional safety to insert/update specs, gallery and parameters)
    public static function save(array $prod): bool
    {
        $db = Database::getConnection();
        $db->beginTransaction();

        try {
            // Save core product details
            $stmt = $db->prepare("
                INSERT INTO products (id, name, sku, category_id, stock, price, sale_price, summary, description, active, featured, new, bestseller)
                VALUES (:id, :name, :sku, :category_id, :stock, :price, :sale_price, :summary, :description, :active, :featured, :new, :bestseller)
                ON DUPLICATE KEY UPDATE
                    name = VALUES(name),
                    sku = VALUES(sku),
                    category_id = VALUES(category_id),
                    stock = VALUES(stock),
                    price = VALUES(price),
                    sale_price = VALUES(sale_price),
                    summary = VALUES(summary),
                    description = VALUES(description),
                    active = VALUES(active),
                    featured = VALUES(featured),
                    new = VALUES(new),
                    bestseller = VALUES(bestseller)
            ");

            $stmt->execute([
                'id' => $prod['id'],
                'name' => $prod['name'],
                'sku' => $prod['sku'],
                'category_id' => !empty($prod['category_id']) ? $prod['category_id'] : null,
                'stock' => (int)($prod['stock'] ?? 0),
                'price' => $prod['price'],
                'sale_price' => !empty($prod['sale_price']) ? $prod['sale_price'] : null,
                'summary' => $prod['summary'] ?? null,
                'description' => $prod['description'] ?? null,
                'active' => (int)($prod['active'] ?? 1),
                'featured' => (int)($prod['featured'] ?? 0),
                'new' => (int)($prod['new'] ?? 0),
                'bestseller' => (int)($prod['bestseller'] ?? 0),
            ]);

            $check = $db->prepare("SELECT COUNT(*) FROM products WHERE id = :id");
            $check->execute(['id' => $prod['id']]);
            $count = $check->fetchColumn();
            if ($count == 0) {
                $all = $db->query("SELECT id, sku FROM products")->fetchAll();
                error_log("Diagnostics - All products in DB: " . json_encode($all));
                throw new Exception("Product row with ID '{$prod['id']}' and SKU '{$prod['sku']}' was NOT found in products table after INSERT/UPDATE statement!");
            }

            // Clear existing specs, images, and parameters to reload fresh values
            $db->prepare("DELETE FROM product_specs WHERE product_id = :id")->execute(['id' => $prod['id']]);
            $db->prepare("DELETE FROM product_details WHERE product_id = :id")->execute(['id' => $prod['id']]);
            $db->prepare("DELETE FROM product_images WHERE product_id = :id")->execute(['id' => $prod['id']]);

            // Insert new specifications
            if (!empty($prod['specs'])) {
                $stmtSpecs = $db->prepare("INSERT INTO product_specs (product_id, feature_text) VALUES (:id, :spec)");
                foreach ($prod['specs'] as $spec) {
                    if (trim($spec) !== '') {
                        $stmtSpecs->execute(['id' => $prod['id'], 'spec' => trim($spec)]);
                    }
                }
            }

            // Insert new details parameters
            if (!empty($prod['table'])) {
                $stmtDetails = $db->prepare("INSERT INTO product_details (product_id, parameter_name, parameter_value) VALUES (:id, :param, :val)");
                foreach ($prod['table'] as $param => $val) {
                    if (trim($param) !== '') {
                        $stmtDetails->execute(['id' => $prod['id'], 'param' => trim($param), 'val' => trim($val)]);
                    }
                }
            }

            // Insert images gallery
            if (!empty($prod['image'])) {
                $db->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (:id, :img, 1)")
                   ->execute(['id' => $prod['id'], 'img' => $prod['image']]);
            }

            if (!empty($prod['gallery'])) {
                $stmtImg = $db->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (:id, :img, 0)");
                foreach ($prod['gallery'] as $galleryImg) {
                    if (trim($galleryImg) !== '' && trim($galleryImg) !== trim($prod['image'])) {
                        $stmtImg->execute(['id' => $prod['id'], 'img' => trim($galleryImg)]);
                    }
                }
            }

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            error_log("Product save failed: " . $e->getMessage());
            return false;
        }
    }

    // Delete product listing
    public static function delete(string $id): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Fetch related products (same category, active, excluding current product)
    public static function getRelated(string $productId, string $categoryId, int $limit = 3): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT p.*, pi.image_path as image
            FROM products p
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
            WHERE p.category_id = :category_id AND p.id != :id AND p.active = 1
            LIMIT :limit
        ");
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_STR);
        $stmt->bindValue(':id', $productId, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
