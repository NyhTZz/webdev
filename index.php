<!DOCTYPE html>
<html>
  <head> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <span class="badge text-bg-primary">
        <form action="process.php" method="POST">
            <div class = "mb-3">
                <label for="formGroupExampleInput" class="form-label">Student ID</label>
                <input type="text" class="form-control" name="studID">
            </div>
            <div class="mb-3">
                <label for="formGroupExampleInput2" class="form-label">Full Name</label>
                <input type="text" class="form-control" name="fname">
            </div>
            <div class="mb-3">
                <label for="formGroupExampleInput2" class="form-label">Email</label>
                <input type="text" class="form-control" name="email">
            </div>
            <div class="mb-3">
                <label for="formGroupExampleInput2" class="form-label">Age</label>
                <input type="text" class="form-control" name="age">
            </div>
            <input class="btn btn-primary" type="submit" value="Submit">
        </form>
    </span>
  </body>
</html>