<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leader Dashboard</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Header -->
    <div class="card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0">Welcome, {{ auth()->user()->name }}</h4>
                <small class="text-muted">Leader Dashboard</small>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Add Member -->
    <div class="card mb-4">
        <div class="card-header">
            <strong>Add Member</strong>
        </div>
        <div class="card-body">
            <form method="POST" action="/add-member">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <input class="form-control" name="name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input class="form-control" type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>

                <button class="btn btn-primary">Add Member</button>
                @if ($errors->any())
                    <div style="color:red;">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Members List -->
    <div class="card">
        <div class="card-header">
            <strong>Your Members</strong>
        </div>

        <div class="card-body p-0">
            @if($members->count())
                <table class="table table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>
                                    <form method="POST"
                                          action="/delete-member/{{ $member->id }}"
                                          onsubmit="return confirm('Delete this member?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center p-3 mb-0 text-muted">
                    No members added yet
                </p>
            @endif
        </div>
    </div>

</div>

</body>
</html>
