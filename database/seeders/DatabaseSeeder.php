<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Permissions ---
        $permissions = [
            'products.view','products.create','products.edit','products.delete',
            'categories.view','categories.create','categories.edit','categories.delete',
            'stock.view','stock.adjust',
            'suppliers.view','suppliers.create','suppliers.edit',
            'orders.view','orders.create','orders.approve','orders.receive',
            'reports.view',
            'alerts.view','alerts.resolve',
            'users.view','users.manage',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // --- Roles ---
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions($permissions);

        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $managerRole->syncPermissions([
            'products.view','products.create','products.edit',
            'categories.view','categories.create','categories.edit',
            'stock.view','stock.adjust',
            'suppliers.view','suppliers.create','suppliers.edit',
            'orders.view','orders.create','orders.approve','orders.receive',
            'reports.view',
            'alerts.view','alerts.resolve',
        ]);

        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staffRole->syncPermissions([
            'products.view','categories.view','stock.view','stock.adjust',
            'suppliers.view','orders.view','alerts.view',
        ]);

        // --- Users ---
        $admin = User::firstOrCreate(
            ['email' => 'admin@warehouse.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password'), 'is_active' => true]
        );
        $admin->syncRoles(['admin']);

        $manager = User::firstOrCreate(
            ['email' => 'manager@warehouse.com'],
            ['name' => 'Sarah Manager', 'password' => bcrypt('password'), 'is_active' => true]
        );
        $manager->syncRoles(['manager']);

        $staff = User::firstOrCreate(
            ['email' => 'staff@warehouse.com'],
            ['name' => 'John Staff', 'password' => bcrypt('password'), 'is_active' => true]
        );
        $staff->syncRoles(['staff']);

        // --- Categories ---
        $catData = [
            ['name' => 'Electronics',       'color' => '#06b6d4', 'slug' => 'electronics'],
            ['name' => 'Furniture',          'color' => '#f59e0b', 'slug' => 'furniture'],
            ['name' => 'Clothing',           'color' => '#10b981', 'slug' => 'clothing'],
            ['name' => 'Office Supplies',    'color' => '#3b82f6', 'slug' => 'office-supplies'],
            ['name' => 'Industrial Tools',   'color' => '#ef4444', 'slug' => 'industrial-tools'],
            ['name' => 'Food & Beverages',   'color' => '#f97316', 'slug' => 'food-beverages'],
            ['name' => 'Cleaning Products',  'color' => '#8b5cf6', 'slug' => 'cleaning-products'],
        ];
        $categories = [];
        foreach ($catData as $cat) {
            $categories[] = Category::firstOrCreate(['name' => $cat['name']], array_merge($cat, ['is_active' => true]));
        }

        // --- Suppliers ---
        $supplierData = [
            ['name'=>'TechVision Corp','contact_person'=>'Alice Chen','email'=>'alice@techvision.com','phone'=>'+1-555-0101','country'=>'USA','credit_limit'=>50000,'payment_terms'=>30],
            ['name'=>'FurniCraft Ltd','contact_person'=>'Bob Williams','email'=>'bob@furnicraft.com','phone'=>'+44-20-7946','country'=>'UK','credit_limit'=>30000,'payment_terms'=>45],
            ['name'=>'FashionHub','contact_person'=>'Carlos Mendez','email'=>'carlos@fashionhub.com','phone'=>'+34-91-5551','country'=>'Spain','credit_limit'=>20000,'payment_terms'=>30],
            ['name'=>'OfficeDepot Pro','contact_person'=>'Diana Park','email'=>'diana@officedepot.com','phone'=>'+1-555-0202','country'=>'USA','credit_limit'=>15000,'payment_terms'=>15],
            ['name'=>'IndustrialForce','contact_person'=>'Erik Larsen','email'=>'erik@indforce.com','phone'=>'+46-8-5551','country'=>'Sweden','credit_limit'=>60000,'payment_terms'=>60],
        ];
        $suppliers = [];
        foreach ($supplierData as $s) {
            $suppliers[] = Supplier::firstOrCreate(
                ['email' => $s['email']],
                array_merge($s, ['status' => 'active'])
            );
        }

        // --- Products ---
        $productData = [
            // Electronics
            ['name'=>'Dell Laptop Pro 15"','sku'=>'EL-LP-001','category'=>0,'unit_price'=>1299.99,'cost_price'=>899.99,'quantity'=>45,'min_stock_level'=>10,'reorder_point'=>15,'max_stock_level'=>100,'unit'=>'pcs','location'=>'A-01-01'],
            ['name'=>'Wireless Keyboard MX','sku'=>'EL-KB-002','category'=>0,'unit_price'=>89.99,'cost_price'=>42.00,'quantity'=>120,'min_stock_level'=>20,'reorder_point'=>30,'max_stock_level'=>300,'unit'=>'pcs','location'=>'A-01-02'],
            ['name'=>'USB-C Hub 7-Port','sku'=>'EL-HB-003','category'=>0,'unit_price'=>49.99,'cost_price'=>18.50,'quantity'=>8,'min_stock_level'=>15,'reorder_point'=>25,'max_stock_level'=>150,'unit'=>'pcs','location'=>'A-01-03'],
            ['name'=>'27" 4K Monitor','sku'=>'EL-MN-004','category'=>0,'unit_price'=>599.99,'cost_price'=>380.00,'quantity'=>22,'min_stock_level'=>5,'reorder_point'=>10,'max_stock_level'=>50,'unit'=>'pcs','location'=>'A-02-01'],
            ['name'=>'Noise-Cancelling Headphones','sku'=>'EL-HP-005','category'=>0,'unit_price'=>249.99,'cost_price'=>140.00,'quantity'=>0,'min_stock_level'=>10,'reorder_point'=>15,'max_stock_level'=>80,'unit'=>'pcs','location'=>'A-02-02'],
            // Furniture
            ['name'=>'Ergonomic Office Chair','sku'=>'FN-CH-001','category'=>1,'unit_price'=>399.99,'cost_price'=>220.00,'quantity'=>35,'min_stock_level'=>5,'reorder_point'=>10,'max_stock_level'=>60,'unit'=>'pcs','location'=>'B-01-01'],
            ['name'=>'Standing Desk 180cm','sku'=>'FN-DK-002','category'=>1,'unit_price'=>699.99,'cost_price'=>420.00,'quantity'=>18,'min_stock_level'=>3,'reorder_point'=>5,'max_stock_level'=>30,'unit'=>'pcs','location'=>'B-01-02'],
            ['name'=>'Bookshelf 5-Tier','sku'=>'FN-BK-003','category'=>1,'unit_price'=>149.99,'cost_price'=>72.00,'quantity'=>4,'min_stock_level'=>5,'reorder_point'=>8,'max_stock_level'=>40,'unit'=>'pcs','location'=>'B-02-01'],
            // Clothing
            ['name'=>'Cotton T-Shirt (White, L)','sku'=>'CL-TS-001','category'=>2,'unit_price'=>19.99,'cost_price'=>6.50,'quantity'=>350,'min_stock_level'=>50,'reorder_point'=>100,'max_stock_level'=>500,'unit'=>'pcs','location'=>'C-01-01'],
            ['name'=>'Denim Jeans (32x32)','sku'=>'CL-JN-002','category'=>2,'unit_price'=>59.99,'cost_price'=>22.00,'quantity'=>200,'min_stock_level'=>30,'reorder_point'=>60,'max_stock_level'=>400,'unit'=>'pcs','location'=>'C-01-02'],
            ['name'=>'Work Boots Size 10','sku'=>'CL-BT-003','category'=>2,'unit_price'=>129.99,'cost_price'=>58.00,'quantity'=>45,'min_stock_level'=>10,'reorder_point'=>20,'max_stock_level'=>100,'unit'=>'pairs','location'=>'C-02-01'],
            // Office Supplies
            ['name'=>'A4 Copy Paper (500 sheets)','sku'=>'OS-PP-001','category'=>3,'unit_price'=>8.99,'cost_price'=>4.20,'quantity'=>800,'min_stock_level'=>100,'reorder_point'=>200,'max_stock_level'=>2000,'unit'=>'reams','location'=>'D-01-01'],
            ['name'=>'Ballpoint Pen Set (10pc)','sku'=>'OS-PN-002','category'=>3,'unit_price'=>5.99,'cost_price'=>1.80,'quantity'=>600,'min_stock_level'=>50,'reorder_point'=>100,'max_stock_level'=>1000,'unit'=>'sets','location'=>'D-01-02'],
            ['name'=>'Filing Cabinet 4-Drawer','sku'=>'OS-FC-003','category'=>3,'unit_price'=>199.99,'cost_price'=>98.00,'quantity'=>12,'min_stock_level'=>3,'reorder_point'=>5,'max_stock_level'=>25,'unit'=>'pcs','location'=>'D-02-01'],
            // Industrial Tools
            ['name'=>'Cordless Drill 18V','sku'=>'IT-DR-001','category'=>4,'unit_price'=>149.99,'cost_price'=>78.00,'quantity'=>30,'min_stock_level'=>8,'reorder_point'=>12,'max_stock_level'=>60,'unit'=>'pcs','location'=>'E-01-01'],
            ['name'=>'Safety Gloves (L, Pair)','sku'=>'IT-GL-002','category'=>4,'unit_price'=>12.99,'cost_price'=>4.50,'quantity'=>250,'min_stock_level'=>40,'reorder_point'=>80,'max_stock_level'=>500,'unit'=>'pairs','location'=>'E-01-02'],
            ['name'=>'Hard Hat Yellow','sku'=>'IT-HH-003','category'=>4,'unit_price'=>24.99,'cost_price'=>9.00,'quantity'=>90,'min_stock_level'=>20,'reorder_point'=>40,'max_stock_level'=>200,'unit'=>'pcs','location'=>'E-02-01'],
        ];

        $products = [];
        foreach ($productData as $i => $pd) {
            $p = Product::firstOrCreate(
                ['sku' => $pd['sku']],
                [
                    'name'            => $pd['name'],
                    'category_id'     => $categories[$pd['category']]->id,
                    'unit_price'      => $pd['unit_price'],
                    'cost_price'      => $pd['cost_price'],
                    'quantity'        => $pd['quantity'],
                    'min_stock_level' => $pd['min_stock_level'],
                    'reorder_point'   => $pd['reorder_point'],
                    'max_stock_level' => $pd['max_stock_level'],
                    'unit'            => $pd['unit'],
                    'location'        => $pd['location'],
                    'is_active'       => true,
                ]
            );
            $products[] = $p;

            // Create initial stock transaction
            if (!StockTransaction::where('product_id', $p->id)->exists()) {
                StockTransaction::create([
                    'product_id'       => $p->id,
                    'user_id'          => $admin->id,
                    'type'             => 'in',
                    'quantity'         => $pd['quantity'],
                    'quantity_before'  => 0,
                    'quantity_after'   => $pd['quantity'],
                    'reason'           => 'Initial stock load',
                    'transaction_date' => now()->subDays(30),
                ]);
            }
        }

        // --- Sample Movements (last 30 days) ---
        if (StockTransaction::count() <= count($products)) {
            $types = ['out', 'out', 'out', 'in', 'adjustment'];
            $reasons = ['Customer order', 'Retail sale', 'Wholesale dispatch', 'Supplier delivery', 'Stock correction'];
            for ($i = 0; $i < 60; $i++) {
                $product = $products[array_rand($products)];
                $type    = $types[array_rand($types)];
                $qty     = rand(1, min(20, max(1, $product->quantity)));
                $delta   = ($type === 'in') ? $qty : -$qty;
                $before  = $product->quantity;
                $after   = max(0, $before + $delta);

                StockTransaction::create([
                    'product_id'       => $product->id,
                    'user_id'          => [$admin->id, $manager->id, $staff->id][array_rand([0,1,2])],
                    'type'             => $type,
                    'quantity'         => $delta,
                    'quantity_before'  => $before,
                    'quantity_after'   => $after,
                    'reason'           => $reasons[array_rand($reasons)],
                    'transaction_date' => now()->subDays(rand(0, 29))->subHours(rand(0, 23)),
                ]);
            }
        }

        // --- Sample Purchase Order ---
        if (!PurchaseOrder::exists()) {
            $po = PurchaseOrder::create([
                'supplier_id'   => $suppliers[0]->id,
                'user_id'       => $manager->id,
                'status'        => 'approved',
                'order_date'    => now()->subDays(5),
                'expected_date' => now()->addDays(10),
                'tax_amount'    => 89.50,
                'subtotal'      => 895.00,
                'total_amount'  => 984.50,
                'notes'         => 'Urgent restock of electronics',
                'approved_by'   => $admin->id,
                'approved_at'   => now()->subDays(4),
            ]);

            OrderItem::create([
                'purchase_order_id' => $po->id,
                'product_id'        => $products[0]->id,
                'quantity_ordered'  => 5,
                'quantity_received' => 0,
                'unit_price'        => 899.99,
                'total_price'       => 4499.95,
            ]);
            OrderItem::create([
                'purchase_order_id' => $po->id,
                'product_id'        => $products[2]->id,
                'quantity_ordered'  => 20,
                'quantity_received' => 0,
                'unit_price'        => 18.50,
                'total_price'       => 370.00,
            ]);
        }

        // --- Alerts ---
        if (!Alert::exists()) {
            foreach ($products as $product) {
                app(\App\Services\AlertService::class)->checkProduct($product);
            }
        }
    }
}
