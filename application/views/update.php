<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    #btn {
        display: inline;
        width: 100px;
        margin-left: 625px;
    }

    .form-container {
        max-width: 400px;
        margin: 2rem auto;
        padding: 1.5rem;
        background: #f9f9f9;
        border-radius: 1rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        font-family: sans-serif;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    @media (max-width: 500px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-field {
        position: relative;
        margin-top: 1rem;
    }

    .form-field input {
        width: 100%;
        border: none;
        border-bottom: 2px solid #ccc;
        padding: 0.5rem 0;
        font-size: 1rem;
        background: transparent;
        transition: border-color 0.2s;
    }

    .form-field input:focus {
        outline: none;
        border-bottom-color: #0077ff;
    }

    .form-field label {
        position: absolute;
        left: 0;
        top: 0.5rem;
        font-size: 0.9rem;
        color: #666;
        pointer-events: none;
        transition: transform 0.2s, font-size 0.2s;
    }

    .form-field input:focus+label,
    .form-field input:not(:placeholder-shown)+label {
        transform: translateY(-1.2rem);
        font-size: 0.8rem;
        color: #0077ff;
    }

    .submit-btn {
        position: relative;
        display: block;
        width: 100%;
        margin-top: 2rem;
        background: #0077ff;
        color: white;
        border: none;
        padding: 0.75rem;
        font-size: 1rem;
        border-radius: 2rem;
        cursor: pointer;
        overflow: hidden;
        transition: background 0.3s;
    }

    .submit-btn:hover {
        background: #005bb5;
    }

    .submit-btn::after {
        content: '';
        position: absolute;
        height: 100%;
        width: 0;
        top: 0;
        left: 50%;
        background: rgba(255, 255, 255, 0.2);
        transform: translateX(-50%);
        transition: width 0.3s;
    }

    .submit-btn:hover::after {
        width: 200%;
    }
</style>

<body>
 <?php
    $i = 1;
    foreach ($data as $row): ?>
        <div class="form-container">
        <form method="post">
                <div class="form-grid">
                    <!-- First Name -->
                    <div class="form-field">
                        <input type="text" id="firstName2" name="first_name" value="<?= $row->first_name ?>" placeholder=" "
                            required>
                        <label for="firstName2">First Name</label>
                    </div>

                    <!-- Last Name -->
                    <div class="form-field">
                        <input type="text" id="lastName2" name="last_name" value="<?= $row->last_name ?>" placeholder=" "
                            required>
                        <label for="lastName2">Last Name</label>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-field">
                    <input type="email" id="email2" name="email" value="<?= $row->email ?>" placeholder=" " required>
                    <label for="email2">Email Address</label>
                </div>

                <!-- Submit -->
                <button type="submit" name="update" value="update" class="submit-btn">Submit</button>
            </form>
        </div>
    <?php endforeach; ?>

</html>