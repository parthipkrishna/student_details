<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light"></body>

@yield('content')


<script>
    function addRow() {
    let row = `
        <div class="row mb-3">
            <div class="col-md-5">
                <input type="text" name="subjects[]" class="form-control" placeholder="Subject">
            </div>

            <div class="col-md-5">
                <input type="number" name="marks[]" class="form-control" placeholder="Marks">
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger w-100" onclick="this.closest('.row').remove()">
                    X
                </button>
            </div>
        </div>`;
        
        document.getElementById('subject-area').insertAdjacentHTML('beforeend', row);
    }
 </script>
</body>
</html>