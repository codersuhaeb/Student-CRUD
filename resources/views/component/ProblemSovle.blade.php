@extends('app')
@section('title', 'Problem Solve')
@section('content')
    <div class="col-md-12 d-flex align-items-center justify-content-center mb-4">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <div class="w-100"><h1 class="m-0 font-weight-bold text-primary text-center">Problem 1</h1></div>
                    <div class="w-100">
                    <?php
                    function checkOddEven($number)
                    {
                        if ($number % 2 == 0) {
                            echo "<h3 class='m-0 font-weight-bold text-primary text-center'>$number is Even</h3>";
                        } else {
                            echo "<h3 class='m-0 font-weight-bold text-primary text-center'>$number is Odd</h3>";
                        }
                    }
                    
                    checkOddEven(5); // Output: 5 is Odd
                    checkOddEven(10); // Output: 10 is Even
                    ?>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h1 class="m-0 font-weight-bold text-primary text-center">Problem 2</h1><br>

                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <h5>Given the following array: 10, 5, 8, 20, 3, 15</h5>
                <?php
                    $numbers = [10, 5, 8, 20, 3, 15];
                    $max = max($numbers);
                    echo "<h6 class='m-0 font-weight-bold text-primary text-center'>The largest number in the array is: $max</h6>";
                    $min= min($numbers);
                    echo "<h6 class='m-0 font-weight-bold text-primary text-center'>The smallest number in the array is: $min</h6>";    
                    $sum = array_sum($numbers);
                    echo "<h6 class='m-0 font-weight-bold text-primary text-center'>The sum of all numbers in the array is: $sum</h6>";
                    $sortedNumbers = $numbers;
                    sort($sortedNumbers);
                    echo "<h6 class='m-0 font-weight-bold text-primary text-center'>The sorted array is: " . implode(", ", $sortedNumbers) . "</h6>";       
                ?>
            </div>
        </div>

    @endsection
