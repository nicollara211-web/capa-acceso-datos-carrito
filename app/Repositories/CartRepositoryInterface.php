<?php

namespace App\Repositories;

interface CartRepositoryInterface
{
    public function getCartByUserId(int $userId);
    public function addItem(int $userId, int $productId, int $quantity);
    public function removeItem(int $userId, int $productId);
    public function updateQuantity(int $userId, int $productId, int $quantity);
    public function clearCart(int $userId);
}