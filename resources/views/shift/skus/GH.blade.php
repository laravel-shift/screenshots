@extends('layouts.pr')

@section('description')

<p>This pull request contains changes for converting your Guzzle requests to <a class="text-blue-500" href="https://laravel.com/docs/http-client">Laravel's HTTP client</a> automated by the <a class="text-blue-500" href="https://laravelshift.com/guzzle-to-http-client-converter">Guzzle to HTTP Client Shift</a>. Feel free to commit any additional changes to the <code>shift-{{ $number }}</code> branch.</p>

<p><strong>Before merging</strong>, you need to:</p>

<ul class="ml-6 list-disc">
    <li class="mb-1">Checkout the <code>shift-{{ $number }}</code> branch</li>
    <li class="mb-1">Review <strong>all</strong> pull request comments for additional changes</li>
    <li class="mb-1">Run <code>composer update</code> (if the scripts fail, add <code>--no-scripts</code>)</li>
    <li class="mb-1">Thoroughly test your application (<a class="text-blue-500" href="https://laravelshift.com/laravel-test-generator">no tests?</a>, <a class="text-blue-500" href="https://laravelshift.com/ci-generator">no CI?</a>)</li>
</ul>

@endsection
