<?php
/**
 * Database-only chatbot for AutoMax (car_management DB).
 * Matches user intent → runs a safe parameterized SQL query → returns DB answer.
 */

require_once __DIR__ . '/../config/database.php';

class DatabaseChatbot
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function ask(string $message): array
    {
        $message = trim(strtolower($message));
        if ($message === '') {
            return ['answer' => "Please type a question.", 'intent' => 'empty'];
        }

        $intent = $this->detectIntent($message);

        return match ($intent) {
            'car_count'         => $this->carCount(),
            'car_list'          => $this->carList(),
            'car_by_brand'      => $this->carByBrand($message),
            'car_price_range'   => $this->carByPriceRange($message),
            'available_cars'    => $this->carsByStatus('available'),
            'sold_cars'         => $this->carsByStatus('sold'),
            'car_by_year'       => $this->carByYear($message),
            'car_by_fuel'       => $this->carByFuel($message),
            'total_sales'       => $this->totalSales(),
            'sales_count'       => $this->salesCount(),
            'pending_payments'  => $this->pendingPayments(),
            'total_purchases'   => $this->totalPurchases(),
            'purchases_count'   => $this->purchasesCount(),
            'profit_loss'       => $this->profitLoss(),
            'top_customer'      => $this->topCustomer(),
            'customer_count'    => $this->customerCount(),
            'customer_list'     => $this->customerList(),
            'recent_sales'      => $this->recentSales(),
            'recent_purchases'  => $this->recentPurchases(),
            'dealership_info'   => $this->dealershipInfo(),
            default             => [
                'answer' => "Sorry, I can only answer questions about cars, sales, purchases, customers, and reports from our database.\n\nTry: 'how many cars?', 'total sales?', 'profit?', 'available cars', 'cars by Toyota', 'cars between 10000 and 30000', 'pending payments', 'recent sales', 'top customer', 'dealership info'.",
                'intent' => 'unknown',
            ],
        };
    }

    /* ---------- Intent detection (order matters: specific → general) ---------- */
    private function detectIntent(string $m): string
    {
        if (preg_match('/dealership|company\s*info|contact\s*info|store\s*info/', $m))        return 'dealership_info';
        if (preg_match('/profit|loss|net\s*income/', $m))                                     return 'profit_loss';
        if (preg_match('/top\s*customer|best\s*customer/', $m))                               return 'top_customer';
        if (preg_match('/how many customers|number of customers|customer count/', $m))        return 'customer_count';
        if (preg_match('/list.*customers?|show.*customers?|all\s*customers?/', $m))          return 'customer_list';
        if (preg_match('/pending\s*payment|unpaid|partial\s*payment/', $m))                   return 'pending_payments';
        if (preg_match('/recent\s*sales|latest\s*sales/', $m))                                return 'recent_sales';
        if (preg_match('/recent\s*purchase|latest\s*purchase/', $m))                          return 'recent_purchases';
        if (preg_match('/total\s*sales|sales\s*amount|revenue/', $m))                         return 'total_sales';
        if (preg_match('/how many sales|number of sales|sales count/', $m))                   return 'sales_count';
        if (preg_match('/total\s*purchase|purchase\s*amount|expense/', $m))                   return 'total_purchases';
        if (preg_match('/how many purchases|number of purchases/', $m))                       return 'purchases_count';
        if (preg_match('/available\s*cars?|unsold\s*cars?|in\s*stock/', $m))                  return 'available_cars';
        if (preg_match('/sold\s*cars?/', $m))                                                 return 'sold_cars';
        if (preg_match('/price.*between|between.*price|price.*range/', $m))                   return 'car_price_range';
        if (preg_match('/cars?\s*(from|of)\s*(19|20)\d{2}/', $m))                             return 'car_by_year';
        if (preg_match('/electric\s*cars?|petrol\s*cars?|diesel\s*cars?|hybrid\s*cars?|cng\s*cars?/', $m)) return 'car_by_fuel';
        if (preg_match('/cars?\s+(by|from|of)\s+[a-z]/', $m))                                 return 'car_by_brand';
        if (preg_match('/list.*cars?|show.*cars?|all\s*cars?/', $m))                          return 'car_list';
        if (preg_match('/how many cars|number of cars|total cars|car count/', $m))            return 'car_count';
        return 'unknown';
    }

    /* ---------- Cars ---------- */

    private function carCount(): array
    {
        $n = (int)$this->db->query("SELECT COUNT(*) FROM cars")->fetchColumn();
        return ['answer' => "There are **{$n}** cars in the database.", 'intent' => 'car_count'];
    }

    private function carList(): array
    {
        $rows = $this->db->query("
            SELECT id, brand, model, year, price, status
            FROM cars ORDER BY id DESC LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) return ['answer' => "No cars found.", 'intent' => 'car_list'];

        $out = "Latest " . count($rows) . " cars:\n";
        foreach ($rows as $r) {
            $out .= "- #{$r['id']} {$r['year']} {$r['brand']} {$r['model']} — \$" . number_format($r['price'], 2) . " ({$r['status']})\n";
        }
        return ['answer' => trim($out), 'intent' => 'car_list'];
    }

    private function carByBrand(string $m): array
    {
        if (!preg_match('/cars?\s+(?:by|from|of)\s+([a-z0-9\-]+)/', $m, $match)) {
            return ['answer' => "Please say e.g. 'cars by Toyota'.", 'intent' => 'car_by_brand'];
        }
        $brand = trim($match[1]);
        $stmt = $this->db->prepare("
            SELECT id, brand, model, year, price, status
            FROM cars WHERE LOWER(brand) LIKE :brand
            ORDER BY id DESC LIMIT 10
        ");
        $stmt->execute([':brand' => '%' . $brand . '%']);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) {
            return ['answer' => "No cars found for brand '{$brand}'.", 'intent' => 'car_by_brand'];
        }

        $out = "Cars by " . ucfirst($brand) . ":\n";
        foreach ($rows as $r) {
            $out .= "- {$r['year']} {$r['brand']} {$r['model']} — \$" . number_format($r['price'], 2) . " ({$r['status']})\n";
        }
        return ['answer' => trim($out), 'intent' => 'car_by_brand'];
    }

    private function carByPriceRange(string $m): array
    {
        if (!preg_match('/between\s+(\d[\d,]*)\s+and\s+(\d[\d,]*)/', $m, $mt)) {
            return ['answer' => "Say e.g. 'cars with price between 10000 and 30000'.", 'intent' => 'car_price_range'];
        }
        $min = (float)str_replace(',', '', $mt[1]);
        $max = (float)str_replace(',', '', $mt[2]);

        $stmt = $this->db->prepare("
            SELECT brand, model, year, price, status
            FROM cars WHERE price BETWEEN :min AND :max
            ORDER BY price ASC LIMIT 15
        ");
        $stmt->execute([':min' => $min, ':max' => $max]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) {
            return ['answer' => "No cars priced between \$" . number_format($min) . " and \$" . number_format($max) . ".", 'intent' => 'car_price_range'];
        }

        $out = "Cars between \$" . number_format($min) . " and \$" . number_format($max) . ":\n";
        foreach ($rows as $r) {
            $out .= "- {$r['year']} {$r['brand']} {$r['model']} — \$" . number_format($r['price'], 2) . " ({$r['status']})\n";
        }
        return ['answer' => trim($out), 'intent' => 'car_price_range'];
    }

    private function carsByStatus(string $status): array
    {
        $stmt = $this->db->prepare("
            SELECT brand, model, year, price
            FROM cars WHERE status = :status
            ORDER BY id DESC LIMIT 15
        ");
        $stmt->execute([':status' => $status]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No {$status} cars right now.", 'intent' => $status . '_cars'];

        $out = count($rows) . " {$status} cars:\n";
        foreach ($rows as $r) {
            $out .= "- {$r['year']} {$r['brand']} {$r['model']} — \$" . number_format($r['price'], 2) . "\n";
        }
        return ['answer' => trim($out), 'intent' => $status . '_cars'];
    }

    private function carByYear(string $m): array
    {
        if (!preg_match('/(19|20)\d{2}/', $m, $mt)) {
            return ['answer' => "Say e.g. 'cars from 2021'.", 'intent' => 'car_by_year'];
        }
        $year = (int)$mt[0];

        $stmt = $this->db->prepare("
            SELECT brand, model, year, price, status
            FROM cars WHERE year = :year
            ORDER BY id DESC LIMIT 15
        ");
        $stmt->execute([':year' => $year]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No cars from {$year}.", 'intent' => 'car_by_year'];

        $out = "Cars from {$year}:\n";
        foreach ($rows as $r) {
            $out .= "- {$r['brand']} {$r['model']} — \$" . number_format($r['price'], 2) . " ({$r['status']})\n";
        }
        return ['answer' => trim($out), 'intent' => 'car_by_year'];
    }

    private function carByFuel(string $m): array
    {
        $map = ['electric' => 'Electric', 'petrol' => 'Petrol', 'diesel' => 'Diesel', 'hybrid' => 'Hybrid', 'cng' => 'CNG'];
        $fuel = null;
        foreach ($map as $kw => $val) {
            if (strpos($m, $kw) !== false) { $fuel = $val; break; }
        }
        if (!$fuel) return ['answer' => "Say e.g. 'electric cars'.", 'intent' => 'car_by_fuel'];

        $stmt = $this->db->prepare("
            SELECT brand, model, year, price, status
            FROM cars WHERE fuel_type = :fuel
            ORDER BY id DESC LIMIT 15
        ");
        $stmt->execute([':fuel' => $fuel]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No {$fuel} cars in stock.", 'intent' => 'car_by_fuel'];

        $out = "{$fuel} cars:\n";
        foreach ($rows as $r) {
            $out .= "- {$r['year']} {$r['brand']} {$r['model']} — \$" . number_format($r['price'], 2) . " ({$r['status']})\n";
        }
        return ['answer' => trim($out), 'intent' => 'car_by_fuel'];
    }

    /* ---------- Sales ---------- */

    private function totalSales(): array
    {
        $sum = (float)$this->db->query("SELECT COALESCE(SUM(selling_price), 0) FROM sales")->fetchColumn();
        return ['answer' => "Total sales amount: **\$" . number_format($sum, 2) . "**", 'intent' => 'total_sales'];
    }

    private function salesCount(): array
    {
        $n = (int)$this->db->query("SELECT COUNT(*) FROM sales")->fetchColumn();
        return ['answer' => "There have been **{$n}** sales.", 'intent' => 'sales_count'];
    }

    private function pendingPayments(): array
    {
        $rows = $this->db->query("
            SELECT s.id, c.name, s.selling_price, s.payment_status, s.sale_date
            FROM sales s JOIN customers c ON c.id = s.customer_id
            WHERE s.payment_status IN ('pending','partial')
            ORDER BY s.sale_date DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No pending payments. All sales are paid. ✅", 'intent' => 'pending_payments'];

        $out = count($rows) . " sale(s) with pending/partial payment:\n";
        foreach ($rows as $r) {
            $out .= "- #{$r['id']} {$r['name']} — \$" . number_format($r['selling_price'], 2) . " ({$r['payment_status']}) on {$r['sale_date']}\n";
        }
        return ['answer' => trim($out), 'intent' => 'pending_payments'];
    }

    private function recentSales(): array
    {
        $rows = $this->db->query("
            SELECT s.id, c.name, s.selling_price, s.sale_date, s.payment_status
            FROM sales s JOIN customers c ON c.id = s.customer_id
            ORDER BY s.sale_date DESC LIMIT 5
        ")->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No sales yet.", 'intent' => 'recent_sales'];

        $out = "Recent sales:\n";
        foreach ($rows as $r) {
            $out .= "- #{$r['id']} {$r['name']} — \$" . number_format($r['selling_price'], 2)
                  . " ({$r['payment_status']}) on {$r['sale_date']}\n";
        }
        return ['answer' => trim($out), 'intent' => 'recent_sales'];
    }

    /* ---------- Purchases ---------- */

    private function totalPurchases(): array
    {
        $sum = (float)$this->db->query("SELECT COALESCE(SUM(purchase_price), 0) FROM purchases")->fetchColumn();
        return ['answer' => "Total purchase amount: **\$" . number_format($sum, 2) . "**", 'intent' => 'total_purchases'];
    }

    private function purchasesCount(): array
    {
        $n = (int)$this->db->query("SELECT COUNT(*) FROM purchases")->fetchColumn();
        return ['answer' => "There have been **{$n}** purchases.", 'intent' => 'purchases_count'];
    }

    private function recentPurchases(): array
    {
        $rows = $this->db->query("
            SELECT id, seller_name, purchase_price, purchase_date
            FROM purchases ORDER BY purchase_date DESC LIMIT 5
        ")->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No purchases yet.", 'intent' => 'recent_purchases'];

        $out = "Recent purchases:\n";
        foreach ($rows as $r) {
            $out .= "- #{$r['id']} from {$r['seller_name']} — \$" . number_format($r['purchase_price'], 2)
                  . " on {$r['purchase_date']}\n";
        }
        return ['answer' => trim($out), 'intent' => 'recent_purchases'];
    }

    /* ---------- Profit / Loss ---------- */

    private function profitLoss(): array
    {
        $sales = (float)$this->db->query("SELECT COALESCE(SUM(selling_price), 0) FROM sales")->fetchColumn();
        $purch = (float)$this->db->query("SELECT COALESCE(SUM(purchase_price), 0) FROM purchases")->fetchColumn();
        $profit = $sales - $purch;
        $label = $profit >= 0 ? 'Profit' : 'Loss';

        return [
            'answer' => "Sales: \$" . number_format($sales, 2)
                      . "\nPurchases: \$" . number_format($purch, 2)
                      . "\n**{$label}: \$" . number_format(abs($profit), 2) . "**",
            'intent' => 'profit_loss',
        ];
    }

    /* ---------- Customers ---------- */

    private function customerCount(): array
    {
        $n = (int)$this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
        return ['answer' => "There are **{$n}** customers.", 'intent' => 'customer_count'];
    }

    private function customerList(): array
    {
        $rows = $this->db->query("
            SELECT id, name, phone, city FROM customers ORDER BY id DESC LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return ['answer' => "No customers yet.", 'intent' => 'customer_list'];

        $out = count($rows) . " customers:\n";
        foreach ($rows as $r) {
            $out .= "- #{$r['id']} {$r['name']} — {$r['phone']}" . ($r['city'] ? " ({$r['city']})" : "") . "\n";
        }
        return ['answer' => trim($out), 'intent' => 'customer_list'];
    }

    private function topCustomer(): array
    {
        $row = $this->db->query("
            SELECT c.name, COUNT(s.id) AS deals, COALESCE(SUM(s.selling_price),0) AS total
            FROM sales s JOIN customers c ON c.id = s.customer_id
            GROUP BY c.id ORDER BY total DESC LIMIT 1
        ")->fetch(PDO::FETCH_ASSOC);

        if (!$row) return ['answer' => "No customer sales yet.", 'intent' => 'top_customer'];

        return [
            'answer' => "Top customer: **{$row['name']}** — {$row['deals']} purchase(s), \$"
                      . number_format($row['total'], 2) . " total.",
            'intent' => 'top_customer',
        ];
    }

    /* ---------- Settings ---------- */

    private function dealershipInfo(): array
    {
        $rows = $this->db->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
        if (!$rows) return ['answer' => "No dealership info configured.", 'intent' => 'dealership_info'];

        $out = "**Dealership Info**\n";
        $labels = [
            'dealership_name'    => 'Name',
            'dealership_address' => 'Address',
            'dealership_phone'   => 'Phone',
            'dealership_email'   => 'Email',
            'currency_symbol'    => 'Currency',
        ];
        foreach ($labels as $key => $label) {
            if (isset($rows[$key])) $out .= "- {$label}: {$rows[$key]}\n";
        }
        return ['answer' => trim($out), 'intent' => 'dealership_info'];
    }
}