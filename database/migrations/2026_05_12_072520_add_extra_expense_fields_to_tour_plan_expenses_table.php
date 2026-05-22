<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraExpenseFieldsToTourPlanExpensesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tour_plan_expenses', function (Blueprint $table) {

            // Labour Charge
            $table->decimal('labour_charge', 10, 2)
                  ->nullable()
                  ->after('sundry');

            // Previous Day Expense
            $table->date('prev_expense_date')
                  ->nullable()
                  ->after('labour_charge');

            $table->decimal('prev_expense_amount', 10, 2)
                  ->nullable()
                  ->after('prev_expense_date');

            // Next Day Expense
            $table->date('next_expense_date')
                  ->nullable()
                  ->after('prev_expense_amount');

            $table->decimal('next_expense_amount', 10, 2)
                  ->nullable()
                  ->after('next_expense_date');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('tour_plan_expenses', function (Blueprint $table) {

            $table->dropColumn([
                'labour_charge',
                'prev_expense_date',
                'prev_expense_amount',
                'next_expense_date',
                'next_expense_amount'
            ]);

        });
    }
}