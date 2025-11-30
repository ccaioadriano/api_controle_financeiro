<?php

use App\Models\Bill;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('BillController', function () {

    // 1. GET /api/bills (Index)
    test('can list bills', function () {
        Bill::factory()->count(5)->create();

        $response = $this->getJson('/api/bills');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'value_to_pay',
                        'expiration_date',
                        'is_paid',
                        'category',
                        'status'
                    ]
                ]
            ]);
    });

    test('can filter bills by status', function () {
        Bill::factory()->create(['is_paid' => true]); // Paid
        Bill::factory()->create(['is_paid' => false, 'expiration_date' => now()->addDay()]); // Pending
        Bill::factory()->create(['is_paid' => false, 'expiration_date' => now()->subDay()]); // Overdue

        // Filter Paid
        $response = $this->getJson('/api/bills?status=paid');
        $response->assertStatus(200)->assertJsonCount(1, 'data');
        expect($response->json('data.0.status'))->toBe('paid');

        // Filter Pending
        $response = $this->getJson('/api/bills?status=pending');
        $response->assertStatus(200)->assertJsonCount(1, 'data');
        expect($response->json('data.0.status'))->toBe('pending');

        // Filter Overdue
        $response = $this->getJson('/api/bills?status=overdue');
        $response->assertStatus(200)->assertJsonCount(1, 'data');
        expect($response->json('data.0.status'))->toBe('overdue');
    });

    test('can filter bills by date range', function () {
        Bill::factory()->create(['created_at' => '2023-01-01']);
        Bill::factory()->create(['created_at' => '2023-01-15']);
        Bill::factory()->create(['created_at' => '2023-02-01']);

        $response = $this->getJson('/api/bills?start_date=2023-01-01&end_date=2023-01-31');

        $response->assertStatus(200)->assertJsonCount(2, 'data');
    });

    test('can filter bills by category', function () {
        Bill::factory()->create(['category' => 'Food']);
        Bill::factory()->create(['category' => 'Transport']);

        $response = $this->getJson('/api/bills?category=food'); // Lowercase check via mutator/scope

        $response->assertStatus(200)->assertJsonCount(1, 'data');
        expect($response->json('data.0.category'))->toBe('food');
    });

    // 2. GET /api/bills/summary (Summary)
    test('can get bills summary', function () {
        // Use start of month to ensure created_at is within the default query range (startOfMonth to endOfMonth)
        // This avoids issues where the test runs on the last day of the month and time differences cause exclusion.
        $date = now()->startOfMonth();

        // 1 Paid: 100.00
        Bill::factory()->create([
            'is_paid' => true,
            'value_to_pay' => 100.00,
            'created_at' => $date
        ]);
        // 1 Pending: 50.00
        Bill::factory()->create([
            'is_paid' => false,
            'expiration_date' => now()->addDay(),
            'value_to_pay' => 50.00,
            'created_at' => $date
        ]);
        // 1 Overdue: 25.00
        Bill::factory()->create([
            'is_paid' => false,
            'expiration_date' => now()->subDay(),
            'value_to_pay' => 25.00,
            'created_at' => $date
        ]);

        $response = $this->getJson('/api/bills/summary');

        $response->assertStatus(200)
            ->assertJson([
                'total_bills' => 3,
                'total_amount' => 175.00,
                'breakdown' => [
                    'paid' => ['count' => 1, 'amount' => 100.00],
                    'pending' => ['count' => 1, 'amount' => 50.00],
                    'overdue' => ['count' => 1, 'amount' => 25.00],
                ]
            ]);
    });

    // 3. GET /api/bills/expiring-soon (Expiring Soon)
    test('can get bills expiring soon', function () {
        // Expiring in 2 days (should show)
        Bill::factory()->create(['is_paid' => false, 'expiration_date' => now()->addDays(2)]);
        // Expiring in 10 days (should NOT show)
        Bill::factory()->create(['is_paid' => false, 'expiration_date' => now()->addDays(10)]);
        // Paid (should NOT show)
        Bill::factory()->create(['is_paid' => true, 'expiration_date' => now()->addDays(2)]);

        $response = $this->getJson('/api/bills/expiring-soon');

        $response->assertStatus(200)->assertJsonCount(1, 'data');
    });

    // 4. POST /api/bills (Store)
    test('can create a bill', function () {
        $data = [
            'name' => 'Internet Bill',
            'value_to_pay' => 99.90,
            'expiration_date' => now()->addDays(5)->format('Y-m-d'),
            'category' => 'Utilities',
            'is_paid' => false,
        ];

        $response = $this->postJson('/api/bills', $data);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('bills', [
            'name' => 'Internet Bill', // Mutator might change this? Check model.
            // Model: name -> trim()->title()->ascii()
            // 'Internet Bill' -> 'Internet Bill'
        ]);
    });

    test('validates bill creation', function () {
        $response = $this->postJson('/api/bills', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'value_to_pay', 'expiration_date']);
    });

    // 5. POST /api/bills/saveAll (Save All)
    test('can save multiple bills', function () {
        $data = [
            'bills' => [
                [
                    'name' => 'Bill 1',
                    'value_to_pay' => 10.00,
                    'expiration_date' => '2023-12-01',
                    'category' => 'Test'
                ],
                [
                    'name' => 'Bill 2',
                    'value_to_pay' => 20.00,
                    'expiration_date' => '2023-12-02',
                    'category' => 'Test'
                ]
            ]
        ];

        $response = $this->postJson('/api/bills/saveAll', $data);

        $response->assertStatus(201)
            ->assertJson(['success' => true])
            ->assertJsonCount(2, 'data');

        $this->assertDatabaseCount('bills', 2);
    });

    // 6. GET /api/bills/{bill} (Show)
    test('can show a bill', function () {
        $bill = Bill::factory()->create();

        $response = $this->getJson("/api/bills/{$bill->id}");

        $response->assertStatus(200)
            ->assertJson(['data' => ['id' => $bill->id]]);
    });

    test('returns 404 for non-existent bill', function () {
        $response = $this->getJson("/api/bills/99999");

        $response->assertStatus(404);
    });

    // 7. PUT /api/bills/{bill} (Update)
    test('can update a bill', function () {
        $bill = Bill::factory()->create(['name' => 'Old Name']);

        $response = $this->putJson("/api/bills/{$bill->id}", [
            'name' => 'New Name',
            'value_to_pay' => 150.00,
            'expiration_date' => $bill->expiration_date->format('Y-m-d'),
            'category' => 'General'
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('bills', [
            'id' => $bill->id,
            'name' => 'New Name'
        ]);
    });

    // 8. DELETE /api/bills/{bill} (Destroy)
    test('can delete a bill', function () {
        $bill = Bill::factory()->create();

        $response = $this->deleteJson("/api/bills/{$bill->id}");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('bills', ['id' => $bill->id]);
    });

});
