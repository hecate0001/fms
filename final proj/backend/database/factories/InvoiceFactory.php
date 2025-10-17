<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Invoice;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        // Generate random products
        $products = collect(range(1, $this->faker->numberBetween(1, 5)))
            ->map(function () {
                $unitCost = $this->faker->numberBetween(500, 5000);
                $quantity = $this->faker->numberBetween(1, 5);
                $discount = $this->faker->numberBetween(0, 20);

                return [
                    'productName' => $this->faker->word(),
                    'unitCost'    => $unitCost,
                    'quantity'    => $quantity,
                    'discount'    => $discount,
                    'total'       => $quantity * $unitCost * (1 - $discount / 100),
                ];
            })
            ->toArray();

        $subtotal = collect($products)->sum('total');
        $vat = $subtotal * 0.12;
        $total = $subtotal + $vat;

        return [
            'invoice_number'     => $this->faker->unique()->numerify('INV-2025-####'),
            'client_name'        => $this->faker->name(),
            'client_email'       => $this->faker->safeEmail(),
            'client_address'     => $this->faker->address(),
            'payment_conditions' => $this->faker->randomElement(['Net 30', 'Net 60', 'Due on Receipt', 'COD']),
            'currency'           => 'PHP',
            'invoice_date'       => $this->faker->dateTimeThisYear(),
            'due_date'           => $this->faker->dateTimeBetween('now', '+2 months'),
            'status'             => $this->faker->randomElement(['Pending', 'Paid', 'Overdue']),
            'subtotal'           => $subtotal,
            'vat'                => $vat,
            'total'              => $total,
            'products'           => $products,
            'additional_info'    => $this->faker->sentence(),
        ];
    }
}
