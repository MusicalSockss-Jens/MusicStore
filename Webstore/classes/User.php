<?php
/**
 * User Class for Authentication
 */
class User {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Get user by email
     */
    public function getByEmail($email) {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        );
    }

    /**
     * Get user by ID
     */
    public function getById($id) {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE id = ?",
            [$id]
        );
    }

    /**
     * Create new user
     */
    public function create($name, $email, $password) {
        // Check if email exists
        if ($this->getByEmail($email)) {
            return false;
        }

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        return $this->db->insert('users', [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);
    }

    /**
     * Verify user credentials
     */
    public function verify($email, $password) {
        $user = $this->getByEmail($email);
        
        if (!$user) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Update user info
     */
    public function update($id, $data) {
        $this->db->update('users', $data, 'id = ?', [$id]);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin($id) {
        $user = $this->getById($id);
        return $user && $user['Admin'] === 'Y';
    }

    /**
     * Get user orders
     */
    public function getOrders($userId) {
        return $this->db->fetchAll(
            "SELECT * FROM orders WHERE customer_id = ? ORDER BY date DESC",
            [$userId]
        );
    }

    public function getOrderById($id) {
        return $this->db->fetchOne(
            "SELECT o.*, u.name as customer_name, u.email as customer_email FROM orders o INNER JOIN users u ON o.customer_id = u.id WHERE o.id = ?",
            [$id]
        );
    }

    /**
     * Get order details
     */
    public function getOrderDetails($orderId) {
        return $this->db->fetchAll(
            "SELECT oi.*, i.name, i.slug FROM order_items oi
             INNER JOIN instruments i ON oi.instrument_id = i.id
             WHERE oi.order_id = ?",
            [$orderId]
        );
    }

    public function updateOrderStatus($orderId, $status) {
        $allowed = ['pending','processing','shipped','delivered','cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $this->db->update('orders', ['status' => $status], 'id = ?', [$orderId]);
        return true;
    }

    /**
     * Create order from cart
     */
    public function createOrder($userId, $cartItems, $totalAmount, $shippingAddress, $paymentMethod) {
        $pdo = $this->db->getPDO();
        $orderItems = [];
        $computedTotal = 0;

        try {
            $pdo->beginTransaction();

            // Validate stock and capture authoritative pricing
            foreach ($cartItems as $item) {
                $instrument = $this->db->fetchOne(
                    "SELECT id, stock, price FROM instruments WHERE id = ? AND is_active = 1 FOR UPDATE",
                    [$item['instrument_id']]
                );

                if (!$instrument || (int)$instrument['stock'] < (int)$item['quantity']) {
                    $pdo->rollBack();
                    return false; // insufficient stock or inactive product
                }

                $linePrice = (float)$instrument['price'];
                $quantity = (int)$item['quantity'];
                $computedTotal += $linePrice * $quantity;

                $orderItems[] = [
                    'instrument_id' => $instrument['id'],
                    'quantity' => $quantity,
                    'price' => $linePrice,
                    'new_stock' => (int)$instrument['stock'] - $quantity
                ];
            }

            // Create order with validated total
            $orderId = $this->db->insert('orders', [
                'customer_id' => $userId,
                'total_amount' => $computedTotal,
                'shipping_address' => $shippingAddress,
                'payment_method' => $paymentMethod,
                'status' => 'pending'
            ]);

            // Insert order items and decrement stock
            foreach ($orderItems as $oi) {
                $this->db->insert('order_items', [
                    'order_id' => $orderId,
                    'instrument_id' => $oi['instrument_id'],
                    'quantity' => $oi['quantity'],
                    'price' => $oi['price']
                ]);

                $this->db->update('instruments', ['stock' => $oi['new_stock']], 'id = ?', [$oi['instrument_id']]);
            }

            $pdo->commit();
            return $orderId;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }
}
?>
