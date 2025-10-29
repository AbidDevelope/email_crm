<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abstract Form - Team Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .form-container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }
        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .form-label {
            font-weight: 500;
        }
        .underline-input {
            border: none;
            border-bottom: 1px solid #000;
            border-radius: 0;
            box-shadow: none;
            padding: 0;
            height: auto;
        }
        .underline-input:focus {
            border-color: #000;
            box-shadow: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>2025 Abstract Form - Team Project</h2>
        <p class="text-center mb-4">This form MUST be typed.</p>
        <form>
            <div class="mb-3">
                <label for="title" class="form-label">Title of Project:</label>
                <input type="text" class="form-control underline-input" id="title" required>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label for="teamLeader" class="form-label">Team Leader:</label>
                    <input type="text" class="form-control underline-input" id="teamLeader" required>
                </div>
                <div class="col">
                    <label for="member2" class="form-label">2nd Member:</label>
                    <input type="text" class="form-control underline-input" id="member2" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="member3" class="form-label">3rd Member:</label>
                <input type="text" class="form-control underline-input" id="member3">
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label for="category" class="form-label">Category:</label>
                    <input type="text" class="form-control underline-input" id="category" required>
                </div>
                <div class="col">
                    <label for="division" class="form-label">Division:</label>
                    <input type="text" class="form-control underline-input" id="division" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="abstract" class="form-label">Abstract (250 words or less):</label>
                <textarea class="form-control" id="abstract" rows="4" maxlength="250" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>