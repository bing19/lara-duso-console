<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCurrenciesTable extends Migration
{
	public function up()
	{
		if (!Schema::hasTable('currencies')) {
			Schema::create('currencies', function (Blueprint $table) {
				$table->increments('id');
				$table->string('name', 100);
				$table->string('short_name', 3)->unique();
				$table->string('sign', 10)->nullable();
				$table->decimal('exchange_rate_to_eur', 18, 8)->default(1);
				$table->boolean('is_active')->default(true);
				$table->boolean('is_default')->default(false);
				$table->timestamps();
			});
		} else {
			Schema::table('currencies', function (Blueprint $table) {
				if (!Schema::hasColumn('currencies', 'exchange_rate_to_eur')) {
					$table->decimal('exchange_rate_to_eur', 18, 8)->default(1);
				}
				if (!Schema::hasColumn('currencies', 'is_active')) {
					$table->boolean('is_active')->default(true);
				}
				if (!Schema::hasColumn('currencies', 'is_default')) {
					$table->boolean('is_default')->default(false);
				}
			});
		}

		$eur = DB::table('currencies')->where('short_name', 'EUR')->first();

		if (!$eur) {
			$currencyData = [
				'name' => 'Евро',
				'short_name' => 'EUR',
				'sign' => '€',
				'exchange_rate_to_eur' => 1,
				'is_active' => true,
				'is_default' => true,
			];

			if (Schema::hasColumn('currencies', 'created_at')) {
				$currencyData['created_at'] = date('Y-m-d H:i:s');
			}
			if (Schema::hasColumn('currencies', 'updated_at')) {
				$currencyData['updated_at'] = date('Y-m-d H:i:s');
			}

			DB::table('currencies')->insert($currencyData);
		} else {
			DB::table('currencies')->where('id', $eur->id)->update([
				'name' => $eur->name ?: 'Евро',
				'sign' => $eur->sign ?: '€',
				'exchange_rate_to_eur' => 1,
				'is_active' => true,
				'is_default' => true,
			]);
		}

		DB::table('currencies')
			->where('short_name', '<>', 'EUR')
			->update(['is_default' => false]);
	}

	public function down()
	{
		Schema::dropIfExists('currencies');
	}
}
