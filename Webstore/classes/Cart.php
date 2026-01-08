<?php
/**
 * Shopping Cart Class
 */
class Cart {
    private $db;
    private $userId;
    private $cartId;
    private $isGuest = false;
    private $sessionKey = 'guest_cart';

    public function __construct($db, $userId = null) {
        $this->db = $db;
        $this->userId = $userId;
        $this->isGuest = !$userId;

        if ($this->isGuest) {
            if (!isset($_SESSION[$this->sessionKey])) {
                $_SESSION[$this->sessionKey] = [];
            }
        } else {
            $this->initializeCart();
        }
    }

    /**
     * Initialize or get cart for user
     */
    private function initializeCart() {
        $cart = $this->db->fetchOne(
            "SELECT id FROM cart WHERE user_id = ?",
            [$this->userId]
        );

        if ($cart) {
            $this->cartId = $cart['id'];
        } else {
            $this->cartId = $this->db->insert('cart', ['user_id' => $this->userId]);
        }
    }

    /**
     * Get cart contents
     */
    public function getContents() {
        if ($this->isGuest) {
            return array_values($_SESSION[$this->sessionKey] ?? []);
        }
        if (!$this->cartId) return [];

        return $this->db->fetchAll(
            "SELECT ci.*, i.name, i.price, i.slug, i.stock FROM cart_item ci
             INNER JOIN instruments i ON ci.instrument_id = i.id
             WHERE ci.cart_id = ?
             ORDER BY ci.added_at DESC",
            [$this->cartId]
        );
    }

    /**
     * Add item to cart
     */
    public function addItem($instrumentId, $quantity = 1) {
        $quantity = max(1, (int)$quantity);

        // fetch instrument to get stock/price/name
        $instrument = $this->db->fetchOne("SELECT id, name, price, stock FROM instruments WHERE id = ? AND is_active = 1", [$instrumentId]);
        if (!$instrument) {
            return false;
        }

        $maxQty = max(0, (int)$instrument['stock']);
        if ($maxQty === 0) {
            return false; // out of stock
        }

        if ($this->isGuest) {
            $cart = $_SESSION[$this->sessionKey] ?? [];
            $existingQty = isset($cart[$instrumentId]) ? (int)$cart[$instrumentId]['quantity'] : 0;
            $newQty = min($maxQty, $existingQty + $quantity);

            $cart[$instrumentId] = [
                'id' => $instrumentId, // mimic item id with instrument id for guest
                'instrument_id' => $instrumentId,
                'name' => $instrument['name'],
                'price' => $instrument['price'],
                'quantity' => $newQty,
                'stock' => $instrument['stock'],
            ];
            $_SESSION[$this->sessionKey] = $cart;
            return true;
        }

        if (!$this->cartId) return false;

        $existing = $this->db->fetchOne(
            "SELECT id, quantity FROM cart_item WHERE cart_id = ? AND instrument_id = ?",
            [$this->cartId, $instrumentId]
        );

        if ($existing) {
            $newQty = min($maxQty, (int)$existing['quantity'] + $quantity);
            $this->db->update('cart_item', ['quantity' => $newQty], 'id = ?', [$existing['id']]);
        } else {
            $newQty = min($maxQty, $quantity);
            $this->db->insert('cart_item', [
                'cart_id' => $this->cartId,
                'instrument_id' => $instrumentId,
                'quantity' => $newQty
            ]);
        }

        return true;
    }

    /**
     * Update item quantity
     */
    public function updateQuantity($itemId, $quantity) {
        $quantity = (int)$quantity;
        if ($this->isGuest) {
            if (!isset($_SESSION[$this->sessionKey][$itemId])) {
                return;
            }
            if ($quantity <= 0) {
                unset($_SESSION[$this->sessionKey][$itemId]);
                return;
            }
            $instrument = $this->db->fetchOne("SELECT stock FROM instruments WHERE id = ?", [$itemId]);
            $stock = $instrument ? (int)$instrument['stock'] : 0;
            $newQty = min(max(1, $quantity), max(0, $stock));
            if ($newQty === 0) {
                unset($_SESSION[$this->sessionKey][$itemId]);
            } else {
                $_SESSION[$this->sessionKey][$itemId]['quantity'] = $newQty;
            }
            return;
        }

        if ($quantity <= 0) {
            $this->removeItem($itemId);
        } else {
            $instrument = $this->db->fetchOne(
                "SELECT i.stock FROM cart_item ci INNER JOIN instruments i ON ci.instrument_id = i.id WHERE ci.id = ?",
                [$itemId]
            );
            $stock = $instrument ? (int)$instrument['stock'] : 0;
            $newQty = min(max(1, $quantity), max(0, $stock));
            if ($newQty === 0) {
                $this->removeItem($itemId);
            } else {
                $this->db->update(
                    'cart_item',
                    ['quantity' => $newQty],
                    'id = ?',
                    [$itemId]
                );
            }
        }
    }

    /**
     * Remove item from cart
     */
    public function removeItem($itemId) {
        if ($this->isGuest) {
            unset($_SESSION[$this->sessionKey][$itemId]);
            return;
        }
        $this->db->delete('cart_item', 'id = ?', [$itemId]);
    }

    /**
     * Clear entire cart
     */
    public function clear() {
        if ($this->isGuest) {
            $_SESSION[$this->sessionKey] = [];
            return;
        }
        if ($this->cartId) {
            $this->db->delete('cart_item', 'cart_id = ?', [$this->cartId]);
        }
    }

    /**
     * Get cart total
     */
    public function getTotal() {
        if ($this->isGuest) {
            $total = 0;
            foreach ($this->getContents() as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            return $total;
        }
        if (!$this->cartId) return 0;

        $result = $this->db->fetchOne(
            "SELECT SUM(i.price * ci.quantity) as total FROM cart_item ci
             INNER JOIN instruments i ON ci.instrument_id = i.id
             WHERE ci.cart_id = ?",
            [$this->cartId]
        );

        return $result['total'] ?? 0;
    }

    /**
     * Get item count
     */
    public function getItemCount() {
        if ($this->isGuest) {
            return count($_SESSION[$this->sessionKey] ?? []);
        }
        if (!$this->cartId) return 0;

        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM cart_item WHERE cart_id = ?",
            [$this->cartId]
        );

        return $result['count'] ?? 0;
    }

    /**
     * Get cart ID
     */
    public function getCartId() {
        return $this->cartId;
    }
}
?>
