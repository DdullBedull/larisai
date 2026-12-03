<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Console\Command;

class SeedDemoSales extends Command
{
    protected $signature = 'larisai:seed-sales {email} {--days=30} {--fresh}';

    protected $description = 'Isi data penjualan contoh (tidak mengurangi stok)';

    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('User tidak ditemukan.');
            return 1;
        }

        $menus = $user->menus()->get();
        if ($menus->isEmpty()) {
            $this->error('Buat menu dulu di halaman Menu.');
            return 1;
        }

        if ($this->option('fresh')) {
            $user->transactions()->delete();
        }

        // jam ramai: sore (15-18) dan malam (19-20) paling padat
        $hourWeights = [8 => 2, 9 => 3, 10 => 3, 12 => 5, 13 => 5, 15 => 6, 16 => 9, 17 => 9, 18 => 7, 19 => 8, 20 => 6, 21 => 3];
        $hourPool = [];
        foreach ($hourWeights as $h => $w) {
            $hourPool = array_merge($hourPool, array_fill(0, $w, $h));
        }

        // menu urutan awal lebih laris
        $menuPool = [];
        foreach ($menus->values() as $k => $m) {
            $menuPool = array_merge($menuPool, array_fill(0, max(1, $menus->count() - $k), $m));
        }

        $days = (int) $this->option('days');
        $made = 0;

        for ($d = $days; $d >= 1; $d--) {
            $date = now()->subDays($d)->startOfDay();
            $count = $date->isWeekend() ? rand(25, 40) : rand(14, 26);

            for ($i = 0; $i < $count; $i++) {
                $at = $date->copy()->setTime($hourPool[array_rand($hourPool)], rand(0, 59), rand(0, 59));

                $lines = [];
                $total = 0;
                foreach (range(1, rand(1, 3)) as $_) {
                    $menu = $menuPool[array_rand($menuPool)];
                    $qty = rand(1, 3);
                    $lines[$menu->id] = [
                        'menu_id' => $menu->id,
                        'menu_name' => $menu->name,
                        'price' => $menu->price,
                        'qty' => ($lines[$menu->id]['qty'] ?? 0) + $qty,
                        'subtotal' => 0,
                    ];
                }
                foreach ($lines as &$l) {
                    $l['subtotal'] = $l['price'] * $l['qty'];
                    $total += $l['subtotal'];
                }
                unset($l);

                $t = new Transaction(['user_id' => $user->id, 'total' => $total]);
                $t->created_at = $at;
                $t->updated_at = $at;
                $t->save();
                $t->items()->createMany(array_values($lines));
                $made++;
            }
        }

        $this->info("Selesai: $made transaksi contoh dibuat.");
        return 0;
    }
}