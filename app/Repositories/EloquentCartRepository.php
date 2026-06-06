<?php

namespace App\Repositories;

class EloquentCartRepository implements CartRepositoryInterface
{
    public function getCartByUserId(int $userId)
    {
        return "[DAL] Buscando en la base de datos el carrito del usuario: " . $userId;
    }

    public function addItem(int $userId, int $productId, int $quantity)
    {
        return "[DAL] Insertando en tabla 'cart_items': Producto $productId, Cantidad $quantity para el usuario $userId";
    }

    public function updateQuantity(int $userId, int $productId, int $quantity)
    {
        return "[DAL] Actualizando cantidad a $quantity para el producto $productId";
    }

    public function removeItem(int $userId, int $productId)
    {
        return "[DAL] Eliminando producto $productId del carrito del usuario $userId";
    }

    public function clearCart(int $userId)
    {
        return "[DAL] Vaciando carrito del usuario $userId en la base de datos";
    }
}