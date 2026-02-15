<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Pest\Support\View;

class maincontroller extends Controller
{
    public int $a = 1;
    public int $b = 2;

    public function show1()
    {
        $a = $this->a;
        $b = $this->b;
        $products = ['шкаф', 'стул', 'стол', 'диван', 'кресло'];
        return view('second', compact('a', 'b', 'products'));
    }

    public function showIndex()
    {
        return view('home');
    }
    public function showArray()
    {
        $array = [
            [
                'id' => 1,
                'title' => 'Продукт 1',
                'price' => 500,
                'path' => 'images.jpg'
            ],
            [
                'id' => 2,
                'title' => 'Продукт 2',
                'price' => 1500,
                'path' => 'umirotvoryayushhaya_kartinka_dlya_samyx_bespokojnyx_pirozhochkov__1732808526.png'
            ],
            [
                'id' => 3,
                'title' => 'Продукт 3',
                'price' => 2500,
                'path' => 'pict3.jpg'
            ],
            [
                'id' => 4,
                'title' => 'Продукт 4',
                'price' => 3500,
                'path' => 'pict3.jpg'
            ],
            [
                'id' => 5,
                'title' => 'Продукт 5',
                'price' => 4500,
                'path' => 'pict3.jpg'
            ],
            [
                'id' => 6,
                'title' => 'Продукт 6',
                'price' => 5500,
                'path' => 'pict3.jpg'
            ],
            [
                'id' => 7,
                'title' => 'Продукт 7',
                'price' => 6500,
                'path' => 'pict3.jpg'
            ],
            [
                'id' => 8,
                'title' => 'Продукт 8',
                'price' => 7500,
                'path' => 'pict3.jpg'
            ],
        ];

        return view('array', compact('array'));
    }
}
