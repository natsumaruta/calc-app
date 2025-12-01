<?php

use function Livewire\Volt\{state, mount};

state(['value1', 'value2', 'operator', 'result' => null, 'operatorSymbol' => null]);

//入力された演算子別の演算子記号を割り当てる関数
$getOperatorSymbol = function () {
    switch ($this->operator) {
        case 'addition':
            $this->operatorSymbol = '+';
            break;
        case 'subtraction':
            $this->operatorSymbol = '-';
            break;
        case 'multiplication':
            $this->operatorSymbol = '×';
            break;
        case 'division':
            $this->operatorSymbol = '÷';
            break;
        default:
            $this->operatorSymbol = '?';
    }
};

//入力された演算子別の計算式の関数
$calculateResult = function () {
    switch ($this->operator) {
        case 'addition':
            $this->result = $this->value1 + $this->value2;
            break;
        case 'subtraction':
            $this->result = $this->value1 - $this->value2;
            break;
        case 'multiplication':
            $this->result = $this->value1 * $this->value2;
            break;
        case 'division':
            $this->result = $this->value1 / $this->value2;
            break;
        default:
            $this->result = '無効な演算子です';
    }
};

//URLが開かれた時に行う処理
mount(function () {
    $this->getOperatorSymbol();
    $this->calculateResult();
});

?>

<div class="m-2">
    <h1 class="text-3xl font-bold my-7 ml-4"><span class="green">計算結果</span></h1>
    <p class="text-lg font-semibold my-7 ml-4">{{ $value1 }} {{ $operatorSymbol }} {{ $value2 }} = {{ $result }}</p>
</div>
