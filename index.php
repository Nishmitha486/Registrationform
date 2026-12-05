<?php
$programs = [
    'web-development' => 'Web Development',
    'data-science' => 'Data Science',
    'cybersecurity' => 'Cybersecurity',
    'business' => 'Business Administration',
    'other' => 'Other'
];
$genders = [
    'female' => 'Female',
    'male' => 'Male',
    'non-binary' => 'Non-binary',
    'prefer-not-to-say' => 'Prefer not to say'
];
$degrees = [
    'diploma-computer-applications' => 'Diploma / Certificate — Computer Applications',
    'diploma-mechanical' => 'Diploma / Certificate — Mechanical Engineering',
    'diploma-civil' => 'Diploma / Certificate — Civil Engineering',
    'associate-computer-science' => 'Associate Degree — Computer Science',
    'associate-business' => 'Associate Degree — Business',
    'be-computer-science' => 'B.E. — Computer Science Engineering',
    'be-information-technology' => 'B.E. — Information Technology',
    'be-electronics-communication' => 'B.E. — Electronics and Communication Engineering',
    'be-electrical-electronics' => 'B.E. — Electrical and Electronics Engineering',
    'be-mechanical' => 'B.E. — Mechanical Engineering',
    'be-civil' => 'B.E. — Civil Engineering',
    'be-chemical' => 'B.E. — Chemical Engineering',
    'be-ai-data-science' => 'B.E. — Artificial Intelligence and Data Science',
    'be-biotechnology' => 'B.E. — Biotechnology',
    'bachelors-computer-science' => "Bachelor's Degree — Computer Science",
    'bachelors-data-science' => "Bachelor's Degree — Data Science",
    'bachelors-information-technology' => "Bachelor's Degree — Information Technology",
    'bachelors-business' => "Bachelor's Degree — Business Administration",
    'bachelors-commerce' => "Bachelor's Degree — Commerce",
    'bachelors-arts' => "Bachelor's Degree — Arts and Humanities",
    'bachelors-science' => "Bachelor's Degree — Science",
    'masters-computer-science' => "Master's Degree — Computer Science",
    'masters-data-science' => "Master's Degree — Data Science",
    'masters-engineering' => "Master's Degree — Engineering",
    'masters-business' => "Master's Degree — Business Administration",
    'masters-commerce' => "Master's Degree — Commerce",
    'doctorate-computer-science' => 'Doctoral Degree — Computer Science',
    'doctorate-engineering' => 'Doctoral Degree — Engineering',
    'doctorate-business' => 'Doctoral Degree — Business Administration'
];
$sections = [
    'section-a' => 'Section A',
    'section-b' => 'Section B',
    'section-c' => 'Section C',
    'section-d' => 'Section D'
];

$values = array_fill_keys(['full_name', 'email', 'phone', 'date_of_birth', 'gender', 'program', 'degree', 'section', 'address'], '');
$errors = [];
$submitted = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($values as $key => $value) {
        if (isset($_POST[$key]) && is_string($_POST[$key])) {
            $values[$key] = trim($_POST[$key]);
        }
    }

    if ($values['full_name'] === '') {
        $errors['full_name'] = 'Please enter your full name.';
    } elseif (strlen($values['full_name']) > 100) {
        $errors['full_name'] = 'Your name must be 100 characters or fewer.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($values['phone'] === '' || !preg_match('/^[0-9+().\-\s]{7,20}$/', $values['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }

    if ($values['date_of_birth'] === '') {
        $errors['date_of_birth'] = 'Please select your date of birth.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $values['date_of_birth']);
        if (!$date || $date->format('Y-m-d') !== $values['date_of_birth'] || $date > new DateTime('today')) {
            $errors['date_of_birth'] = 'Please enter a valid date that is not in the future.';
        }
    }

    if (!array_key_exists($values['gender'], $genders)) {
        $errors['gender'] = 'Please select an option.';
    }

    if (!array_key_exists($values['program'], $programs)) {
        $errors['program'] = 'Please select a program.';
    }

    if (!array_key_exists($values['degree'], $degrees)) {
        $errors['degree'] = 'Please select a degree.';
    }

    if (!array_key_exists($values['section'], $sections)) {
        $errors['section'] = 'Please select a section.';
    }

    if ($values['address'] === '') {
        $errors['address'] = 'Please enter your address.';
    } elseif (strlen($values['address']) > 500) {
        $errors['address'] = 'Your address must be 500 characters or fewer.';
    }

    if (!isset($_POST['terms']) || $_POST['terms'] !== 'accepted') {
        $errors['terms'] = 'Please agree to the registration terms.';
    }

    $submitted = empty($errors);
}

function escape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function fieldError($errors, $name) {
    return isset($errors[$name]) ? escape($errors[$name]) : '';
}

function inputField($name, $label, $type, $values, $errors, $options = []) {
    $value = escape($values[$name]);
    $extra = $options['extra'] ?? '';
    $placeholder = isset($options['placeholder']) ? ' placeholder="' . escape($options['placeholder']) . '"' : '';
    $error = fieldError($errors, $name);

    echo '<div class="field">
        <label for="' . $name . '">' . escape($label) . '</label>
        <input id="' . $name . '" name="' . $name . '" type="' . $type . '"' . $extra . $placeholder . ' value="' . $value . '" required aria-describedby="' . $name . '-error">
        <span class="field-error" id="' . $name . '-error">' . $error . '</span>
    </div>';
}

function selectField($name, $label, $choices, $values, $errors, $placeholder) {
    echo '<div class="field">
        <label for="' . $name . '">' . escape($label) . '</label>
        <select id="' . $name . '" name="' . $name . '" required aria-describedby="' . $name . '-error">
            <option value="">' . escape($placeholder) . '</option>';
    foreach ($choices as $key => $text) {
        $selected = $values[$name] === $key ? ' selected' : '';
        echo '<option value="' . escape($key) . '"' . $selected . '>' . escape($text) . '</option>';
    }
    echo '</select>
        <span class="field-error" id="' . $name . '-error">' . fieldError($errors, $name) . '</span>
    </div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Complete the online student registration form.">
    <title>Student Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="page-shell">
        <section class="form-card" aria-labelledby="page-title">
            <header class="card-header">
                <div class="brand-mark" aria-hidden="true">R</div>
                <p class="eyebrow">Registration portal</p>
                <h1 id="page-title"><?php echo $submitted ? 'You’re registered!' : 'Start your next chapter'; ?></h1>
                <p class="intro">
                    <?php if ($submitted): ?>
                        Your application has been received. Here’s a summary of the information you submitted.
                    <?php else: ?>
                        Complete the form below to apply. All fields are required unless noted.
                    <?php endif; ?>
                </p>
            </header>

            <?php if ($submitted): ?>
                <div class="success-banner" role="status">
                    <span class="success-icon" aria-hidden="true">✓</span>
                    <span>Application submitted successfully</span>
                </div>
                <section class="submission-summary" aria-label="Submitted registration details">
                    <?php
                    $summary = [
                        'Full name' => $values['full_name'],
                        'Email address' => $values['email'],
                        'Phone number' => $values['phone'],
                        'Date of birth' => $values['date_of_birth'],
                        'Gender' => $genders[$values['gender']],
                        'Program' => $programs[$values['program']],
                        'Degree / Branch' => $degrees[$values['degree']],
                    ];
                    $summary['Section'] = $sections[$values['section']];
                    $summary['Address'] = $values['address'];
                    foreach ($summary as $label => $value):
                    ?>
                        <div class="summary-item">
                            <span class="summary-label"><?php echo escape($label); ?></span>
                            <span class="summary-value"><?php echo $label === 'Address' ? nl2br(escape($value)) : escape($value); ?></span>
                        </div>
                    <?php endforeach; ?>
                </section>
                <a class="button button-secondary" href="index.php">Submit another application</a>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="error-banner" role="alert">
                        Please review the highlighted fields and try again.
                    </div>
                <?php endif; ?>
                <form id="registration-form" method="post" action="index.php">
                    <div class="form-grid">
                        <?php
                        inputField('full_name', 'Full name', 'text', $values, $errors, [
                            'placeholder' => 'e.g. Alex Morgan',
                            'extra' => ' autocomplete="name" maxlength="100"'
                        ]);
                        inputField('email', 'Email address', 'email', $values, $errors, [
                            'placeholder' => 'you@example.com',
                            'extra' => ' autocomplete="email" maxlength="254"'
                        ]);
                        inputField('phone', 'Phone number', 'tel', $values, $errors, [
                            'placeholder' => '+1 (555) 000-0000',
                            'extra' => ' autocomplete="tel" maxlength="20" pattern="[\d+.\s\x28\x29\x2d]{7,20}"'
                        ]);
                        inputField('date_of_birth', 'Date of birth', 'date', $values, $errors, [
                            'extra' => ' autocomplete="bday"'
                        ]);
                        selectField('gender', 'Gender', $genders, $values, $errors, 'Select an option');
                        selectField('program', 'Program of interest', $programs, $values, $errors, 'Choose a program');
                        selectField('degree', 'Degree / Branch', $degrees, $values, $errors, 'Choose a degree and branch');
                        selectField('section', 'Section', $sections, $values, $errors, 'Choose a section');
                        ?>
                        <div class="field">
                            <label for="address">Home address</label>
                            <textarea id="address" name="address" rows="3" maxlength="500" autocomplete="street-address"
                                      placeholder="Street, city, and postal code" required
                                      aria-describedby="address-error"><?php echo escape($values['address']); ?></textarea>
                            <span class="field-error" id="address-error"><?php echo fieldError($errors, 'address'); ?></span>
                        </div>
                    </div>

                    <div class="terms-row">
                        <input id="terms" name="terms" type="checkbox" value="accepted"
                               <?php echo isset($_POST['terms']) && $_POST['terms'] === 'accepted' ? ' checked' : ''; ?>
                               required aria-describedby="terms-error">
                        <label for="terms">I confirm that the information above is accurate and agree to the registration terms.</label>
                    </div>
                    <span class="field-error terms-error" id="terms-error"><?php echo isset($errors['terms']) ? escape($errors['terms']) : ''; ?></span>

                    <button class="button submit-button" type="submit">
                        <span class="submit-button-label">Submit application</span>
                    </button>
                    <p class="privacy-note">Your information is used only to process this application.</p>
                </form>
            <?php endif; ?>
        </section>
        <footer class="page-footer">A simple, secure way to get started.</footer>
    </main>
    <script>
        function celebrateWithConfetti() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const colors = ['#4967e8', '#704fe6', '#f4b740', '#2b9b70', '#f06b83'];
            const layer = document.createElement('div');
            layer.className = 'confetti-layer';
            layer.setAttribute('aria-hidden', 'true');

            for (let index = 0; index < 48; index += 1) {
                const piece = document.createElement('span');
                piece.className = 'confetti-piece';
                piece.style.left = Math.random() * 100 + 'vw';
                piece.style.backgroundColor = colors[index % colors.length];
                piece.style.animationDelay = Math.random() * 0.4 + 's';
                piece.style.animationDuration = 1.8 + Math.random() * 1.2 + 's';
                piece.style.setProperty('--spin', 360 + Math.random() * 720 + 'deg');
                layer.appendChild(piece);
            }

            document.body.appendChild(layer);
            window.setTimeout(function () {
                layer.remove();
            }, 3500);
        }

        const registrationForm = document.getElementById('registration-form');
        if (registrationForm) {
            registrationForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const button = this.querySelector('.submit-button');
                button.disabled = true;
                button.querySelector('.submit-button-label').textContent = 'Submitting your application...';
                celebrateWithConfetti();
                window.setTimeout(() => this.submit(), 650);
            });
        }
        <?php if ($submitted): ?>
        celebrateWithConfetti();
        <?php endif; ?>
    </script>
</body>
</html>
