<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('imageUrl');
            $table->integer('price')->unsigned();
            $table->integer('quantity')->unsigned();
            $table->string('category');
            $table->timestamps('');
        });

        DB::table('products')->insert([
            [
                'item_name' => 'OPPO Reno7 5G',
                'imageUrl' => 'https://www.oppo.com/content/dam/oppo/common/mkt/v2-2/reno6-5g-oversea/listpage/Phone-list-product-list-Aurora-427-x-600.png',
                'price' => '5999',
                'quantity' => '7',
                'category' => 'OPPO',
            ],
            [
                'item_name' => 'Asus ROG Phone ZS600KL',
                'imageUrl' => 'https://fdn2.mobgsm.com/vv/pics/asus/asus-rog-phone-3.jpg',
                'price' => '13000',
                'quantity' => '9',
                'category' => 'ASUS',
            ],
            [
                'item_name' => 'Iphone X 64GB',
                'imageUrl' => 'https://d1eh9yux7w8iql.cloudfront.net/product_images/36833_4776bbd6-9959-4ea1-85e1-3214d47d481f.jpg',
                'price' => '15000',
                'quantity' => '6',
                'category' => 'IPHONE',
            ],
            [
                'item_name' => 'Iphone 12',
                'imageUrl' => 'https://smart.com.ph/Postpaid/images/default-source/iphone12/reg-1.png',
                'price' => '18500',
                'quantity' => '8',
                'category' => 'IPHONE',
            ],
            [
                'item_name' => 'Samsung Galaxy A54 5G',
                'imageUrl' => 'https://img.us.news.samsung.com/us/wp-content/uploads/2023/03/14124128/SM-A546_Galaxy-A54-5G_Awesome-Violet_Front.png',
                'price' => '6950',
                'quantity' => '5',
                'category' => 'SAMSUNG',
            ],
            [
                'item_name' => 'Samsung Galaxy Flip4',
                'imageUrl' => 'https://images.samsung.com/is/image/samsung/assets/ph/explore/entertainment/galaxy-z-flip4-new-flip-phone-2022/galaxy-z-flip4_banner_introduction_s.jpg?$720_N_JPG$',
                'price' => '25000',
                'quantity' => '9',
                'category' => 'SAMSUNG',
            ],
            [
                'item_name' => 'Infinix Hot 30i',
                'imageUrl' => 'https://www.pinoytechnoguide.com/wp-content/uploads/2023/04/Infinix-Hot-30i.jpg',
                'price' => '12990',
                'quantity' => '10',
                'category' => 'INFINIX',
            ],
            [
                'item_name' => 'Infinix Hot 10 Lite',
                'imageUrl' => 'https://cdn1.smartprix.com/rx-iSjl4rGR9-w1200-h1200/Sjl4rGR9.jpg',
                'price' => '8790',
                'quantity' => '4',
                'category' => 'INFINIX',
            ],
            [
                'item_name' => 'Realme 11',
                'imageUrl' => 'https://cdn1.smartprix.com/rx-ilGShkzSl-w1200-h1200/lGShkzSl.jpg',
                'price' => '16000',
                'quantity' => '8',
                'category' => 'REAL ME',
            ],
            [
                'item_name' => 'Vivo V27',
                'imageUrl' => 'https://asia-exstatic-vivofs.vivo.com/PSee2l50xoirPK7y/1677055992779/bd5979b2c8afc4131fa265fcbbe12de8.png',
                'price' => '11000',
                'quantity' => '12',
                'category' => 'VIVO',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
