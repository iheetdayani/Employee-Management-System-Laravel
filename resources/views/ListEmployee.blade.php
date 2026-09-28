<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Employee List</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"> Employee System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
        aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
          <a class="nav-link" href="#">Delet</a>
          <a class="nav-link" href="#">About System</a>
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </div>
      </div>
    </div>
  </nav>
  <div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">

      <h2>Employee List</h2>

      <a href="{{ route('employees.create') }}" class="btn btn-primary">
        Add Employee
      </a>

    </div>


    @if(session('Success'))
      <div class="alert alert-success">
        {{ session('Success') }}
      </div>
    @endif


    <div class="table-responsive">

      <table class="table table-bordered table-striped table-hover">

        <thead class="table-dark">

          <tr>
            <th>Employee No</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Department</th>
            <th>Email</th>
            <th>DOB</th>
            <th>Gender</th>
            <th>Salary</th>
            <th>Joining Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>

        </thead>


        <tbody>

          @foreach($employees as $employee)

            <tr>

              <td>
                {{ $employee->eno }}
              </td>

              <td>
                {{ $employee->name }}
              </td>

              <td>
                {{ $employee->designation }}
              </td>

              <td>
                {{ $employee->department }}
              </td>

              <td>
                {{ $employee->Email }}
              </td>

              <td>
                {{ $employee->Dob->format('d-m-Y') }}
              </td>

              <td>
                {{ $employee->gender }}
              </td>

              <td>
                ₹{{ $employee->salary }}
              </td>

              <td>
                {{ $employee->joining_date->format('d-m-Y') }}
              </td>

              <td>

                @if($employee->status == 'active')

                  <span class="badge bg-success">
                    Active
                  </span>

                @else

                  <span class="badge bg-danger">
                    Inactive
                  </span>

                @endif

              </td>
              <td>
                <form action="{{route('employees.destroy', $employee->id)}}" method="post">
                  @csrf
                  @method('Delete')
                  <button class="btn btn-danger" type="submit">Delete</button>
                </form>
                <form action="{{route('employees.edit', $employee->id)}}" method="get">
                  @csrf
                  @method('update')
                  <button class="btn btn-warning mt-4">Update</button>
                </form>
              </td>
            </tr>

          @endforeach

        </tbody>

      </table>

    </div>

  </div>
  <footer class="d-flex flex-wrap justify-content-between align-items-center py-3 my-4 border-top">
    <p class="col-md-4 mb-0 text-body-secondary">© 2026 Employee System-Heet Dayani</p> <a href="/"
      class="col-md-4 d-flex align-items-center justify-content-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none"
      aria-label="Bootstrap"> <svg class="bi me-2" width="40" height="32" aria-hidden="true">
        <use xlink:href="#bootstrap"></use>
      </svg> </a>
    <ul class="nav col-md-4 justify-content-end">
      <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Home</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Features</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">Pricing</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">FAQs</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-body-secondary">About</a></li>
    </ul>
  </footer>
</body>

</html>