<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Add New User</title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background: #f0f2f5;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.card {
			background: #ffffff;
			border-radius: 16px;
			box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
			padding: 40px 48px;
			width: 100%;
			max-width: 460px;
		}

		.card-header {
			display: flex;
			align-items: center;
			gap: 12px;
			margin-bottom: 28px;
		}

		.card-header .icon {
			background: #4f46e5;
			color: white;
			border-radius: 10px;
			width: 42px;
			height: 42px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 20px;
		}

		.card-header h2 {
			font-size: 22px;
			font-weight: 700;
			color: #1a1a2e;
		}

		.card-header p {
			font-size: 13px;
			color: #6b7280;
			margin-top: 2px;
		}

		.form-group {
			margin-bottom: 20px;
		}

		.form-group label {
			display: block;
			font-size: 13px;
			font-weight: 600;
			color: #374151;
			margin-bottom: 7px;
			letter-spacing: 0.3px;
		}

		.form-group input {
			width: 100%;
			padding: 11px 14px;
			border: 1.5px solid #e5e7eb;
			border-radius: 9px;
			font-size: 15px;
			color: #1f2937;
			background: #f9fafb;
			transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
			outline: none;
		}

		.form-group input:focus {
			border-color: #4f46e5;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
		}

		.form-group input::placeholder {
			color: #9ca3af;
			font-size: 14px;
		}

		.btn-submit {
			width: 100%;
			padding: 12px;
			background: #4f46e5;
			color: #ffffff;
			border: none;
			border-radius: 9px;
			font-size: 15px;
			font-weight: 600;
			cursor: pointer;
			margin-top: 6px;
			transition: background 0.2s, transform 0.1s;
			letter-spacing: 0.3px;
		}

		.btn-submit:hover {
			background: #4338ca;
		}

		.btn-submit:active {
			transform: scale(0.98);
		}

		.back-link {
			display: flex;
			align-items: center;
			gap: 6px;
			margin-top: 20px;
			justify-content: center;
			font-size: 14px;
			color: #6b7280;
			text-decoration: none;
			transition: color 0.2s;
		}

		.back-link:hover {
			color: #4f46e5;
		}

		.divider {
			height: 1px;
			background: #f3f4f6;
			margin: 24px 0 20px;
		}
	</style>
</head>
<body>

	<div class="card">
		<div class="card-header">
			<div class="icon">&#43;</div>
			<div>
				<h2>Add New User</h2>
				<p>Fill in the details below to add a new entry</p>
			</div>
		</div>

		<div class="divider"></div>

		<form action="addAction.php" method="post" name="add">
			<div class="form-group">
				<label for="name">Full Name</label>
				<input type="text" id="name" name="name" placeholder="e.g. John Doe" required>
			</div>

			<div class="form-group">
				<label for="age">Age</label>
				<input type="number" id="age" name="age" placeholder="e.g. 25" min="1" max="120" required>
			</div>

			<div class="form-group">
				<label for="email">Email Address</label>
				<input type="email" id="email" name="email" placeholder="e.g. john@example.com" required>
			</div>

			<button type="submit" name="submit" class="btn-submit">&#10003; &nbsp;Add User</button>
		</form>

		<a href="index.php" class="back-link">&#8592; Back to Home</a>
	</div>

</body>
</html>

