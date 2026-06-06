<?php

namespace App\Http\Controllers;

use App\Repositories\CartRepositoryInterface;

class CartController
{
    protected $cartRepository;

    // Inyección de la Capa de Acceso a Datos (DAL)
    public function __construct(CartRepositoryInterface $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function verCarrito($userId)
    {
        return $this->cartRepository->getCartByUserId($userId);
    }
}