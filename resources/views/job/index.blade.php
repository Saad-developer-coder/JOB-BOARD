<div>
    <h3>my name is {{ $name }}</h3>
  <h2>job name</h2>

  @foreach ( $data as $job)
  <div>{{ $job['title'] }}: {{ $job['salary'] }}</div>
  
  @endforeach
</div>
