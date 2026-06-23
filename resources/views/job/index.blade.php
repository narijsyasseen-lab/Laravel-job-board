<div>
    <h1>Narjis Yassin</h1>
    <h1>My Name is :{{ $Name }}</h1>
    @foreach ($jobs as $job)
        <div>
            {{ $job['title'] }}: {{ $job['salary'] }}
        </div>
    @endforeach
</div>
