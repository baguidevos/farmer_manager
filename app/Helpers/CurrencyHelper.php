<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Formate un montant en FCFA
     * 
     * @param float|null $amount Le montant à formater
     * @param int $decimals Nombre de décimales (défaut: 0)
     * @return string Le montant formaté avec le suffixe FCFA
     */
    public static function formatFCFA(?float $amount, int $decimals = 0): string
    {
        if ($amount === null) {
            return '—';
        }

        return number_format($amount, $decimals, ',', ' ') . ' FCFA';
    }

    /**
     * Formate un montant en Euros
     * 
     * @param float|null $amount Le montant à formater
     * @param int $decimals Nombre de décimales (défaut: 2)
     * @return string Le montant formaté avec le suffixe €
     */
    public static function formatEUR(?float $amount, int $decimals = 2): string
    {
        if ($amount === null) {
            return '—';
        }

        return number_format($amount, $decimals, ',', ' ') . ' €';
    }

    /**
     * Formate un montant avec une devise personnalisée
     * 
     * @param float|null $amount Le montant à formater
     * @param string $currency Le symbole de la devise
     * @param int $decimals Nombre de décimales (défaut: 2)
     * @return string Le montant formaté avec le symbole de la devise
     */
    public static function format(?float $amount, string $currency = '€', int $decimals = 2): string
    {
        if ($amount === null) {
            return '—';
        }

        return number_format($amount, $decimals, ',', ' ') . ' ' . $currency;
    }
}
