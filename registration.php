<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        .registration-type {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .type-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 15px 30px;
            margin: 0 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        .type-btn:hover, .type-btn.active {
            background: #2980b9;
        }
        .form-section {
            display: none;
        }
        .form-section.active {
            display: block;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        .participant {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #f9f9f9;
        }
        .add-participant {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .add-participant:hover {
            background: #229954;
        }
        .submit-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            width: 100%;
            margin-top: 20px;
        }
        .submit-btn:hover {
            background: #c0392b;
        }
        .preview-section {
            display: none;
        }
        .preview-section.active {
            display: block;
        }
        .edit-btn {
            background: #f39c12;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
        }
        .edit-btn:hover {
            background: #e67e22;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 10px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Event Registration</h1>
        
        <div class="registration-type">
            <button class="type-btn active" id="individual-btn">Register as Individual</button>
            <button class="type-btn" id="school-btn">Register as School</button>
        </div>
        
        <form id="registration-form" method="post" enctype="multipart/form-data">
            <!-- Individual Registration -->
            <div class="form-section active" id="individual-section">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="state">Coming from?</label>
                    <select id="state" name="state" required>
                        <option value="">Select State</option>
                        <option value="Abia">Abia</option>
                        <option value="Adamawa">Adamawa</option>
                        <option value="Akwa Ibom">Akwa Ibom</option>
                        <option value="Anambra">Anambra</option>
                        <option value="Bauchi">Bauchi</option>
                        <option value="Bayelsa">Bayelsa</option>
                        <option value="Benue">Benue</option>
                        <option value="Borno">Borno</option>
                        <option value="Cross River">Cross River</option>
                        <option value="Delta">Delta</option>
                        <option value="Ebonyi">Ebonyi</option>
                        <option value="Edo">Edo</option>
                        <option value="Ekiti">Ekiti</option>
                        <option value="Enugu">Enugu</option>
                        <option value="FCT">Federal Capital Territory</option>
                        <option value="Gombe">Gombe</option>
                        <option value="Imo">Imo</option>
                        <option value="Jigawa">Jigawa</option>
                        <option value="Kaduna">Kaduna</option>
                        <option value="Kano">Kano</option>
                        <option value="Katsina">Katsina</option>
                        <option value="Kebbi">Kebbi</option>
                        <option value="Kogi">Kogi</option>
                        <option value="Kwara">Kwara</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Nasarawa">Nasarawa</option>
                        <option value="Niger">Niger</option>
                        <option value="Ogun">Ogun</option>
                        <option value="Ondo">Ondo</option>
                        <option value="Osun">Osun</option>
                        <option value="Oyo">Oyo</option>
                        <option value="Plateau">Plateau</option>
                        <option value="Rivers">Rivers</option>
                        <option value="Sokoto">Sokoto</option>
                        <option value="Taraba">Taraba</option>
                        <option value="Yobe">Yobe</option>
                        <option value="Zamfara">Zamfara</option>
                    </select>
                </div>
                <input type="hidden" name="registration_type" value="individual">
                <button type="submit" class="submit-btn">Register</button>
            </div>
            
            <!-- School Registration -->
            <div class="form-section" id="school-section">
                <div class="form-group">
                    <label for="school_name">Full Name of School</label>
                    <input type="text" id="school_name" name="school_name" required>
                </div>
                <div class="form-group">
                    <label for="school_address">Address</label>
                    <textarea id="school_address" name="school_address" required></textarea>
                </div>
                <div class="form-group">
                    <label for="school_email">Email</label>
                    <input type="email" id="school_email" name="school_email" required>
                </div>
                <div class="form-group">
                    <label for="school_phone">Phone Number</label>
                    <input type="tel" id="school_phone" name="school_phone" required>
                </div>
                <div class="form-group">
                    <label for="school_logo">School Logo (JPG or PNG, max 5MB)</label>
                    <input type="file" id="school_logo" name="school_logo" accept=".jpg,.jpeg,.png" required>
                </div>
                
                <h3>Participants (Max 11)</h3>
                <div id="participants">
                    <div class="participant">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="participant_name[]" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="participant_role[]" required>
                                <option value="teacher/supervisor">Teacher/Supervisor</option>
                                <option value="student">Student</option>
                                <option value="driver">Driver</option>
                                <option value="others">Others</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="button" class="add-participant" id="add-participant">Add Participant</button>
                
                <input type="hidden" name="registration_type" value="school">
                <button type="button" class="submit-btn" id="preview-btn">Preview</button>
            </div>
        </form>
        
        <!-- Preview Section -->
        <div class="preview-section" id="preview-section">
            <h2>Preview Your Registration</h2>
            <div id="preview-content"></div>
            <button type="button" class="edit-btn" id="edit-btn">Edit</button>
            <button type="submit" form="registration-form" class="submit-btn">Submit</button>
        </div>
    </div>
    
    <!-- Modal for alerts -->
    <div id="alert-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="alert-message"></p>
        </div>
    </div>

    <script>
        const individualBtn = document.getElementById('individual-btn');
        const schoolBtn = document.getElementById('school-btn');
        const individualSection = document.getElementById('individual-section');
        const schoolSection = document.getElementById('school-section');
        const previewSection = document.getElementById('preview-section');
        const previewBtn = document.getElementById('preview-btn');
        const editBtn = document.getElementById('edit-btn');
        const addParticipantBtn = document.getElementById('add-participant');
        const participantsDiv = document.getElementById('participants');
        const previewContent = document.getElementById('preview-content');
        const alertModal = document.getElementById('alert-modal');
        const alertMessage = document.getElementById('alert-message');
        const closeModal = document.querySelector('.close');

        let participantCount = 1;

        individualBtn.addEventListener('click', () => {
            individualBtn.classList.add('active');
            schoolBtn.classList.remove('active');
            individualSection.classList.add('active');
            schoolSection.classList.remove('active');
            previewSection.classList.remove('active');
        });

        schoolBtn.addEventListener('click', () => {
            schoolBtn.classList.add('active');
            individualBtn.classList.remove('active');
            schoolSection.classList.add('active');
            individualSection.classList.remove('active');
            previewSection.classList.remove('active');
        });

        addParticipantBtn.addEventListener('click', () => {
            if (participantCount < 11) {
                participantCount++;
                const participantDiv = document.createElement('div');
                participantDiv.className = 'participant';
                participantDiv.innerHTML = `
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="participant_name[]" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="participant_role[]" required>
                            <option value="teacher/supervisor">Teacher/Supervisor</option>
                            <option value="student">Student</option>
                            <option value="driver">Driver</option>
                            <option value="others">Others</option>
                        </select>
                    </div>
                `;
                participantsDiv.appendChild(participantDiv);
            } else {
                showAlert('Maximum 11 participants allowed.');
            }
        });

        previewBtn.addEventListener('click', () => {
            const formData = new FormData(document.getElementById('registration-form'));
            let previewHTML = '<h3>School Information</h3>';
            previewHTML += `<p><strong>School Name:</strong> ${formData.get('school_name')}</p>`;
            previewHTML += `<p><strong>Address:</strong> ${formData.get('school_address')}</p>`;
            previewHTML += `<p><strong>Email:</strong> ${formData.get('school_email')}</p>`;
            previewHTML += `<p><strong>Phone:</strong> ${formData.get('school_phone')}</p>`;
            previewHTML += `<p><strong>Logo:</strong> ${formData.get('school_logo').name}</p>`;
            
            previewHTML += '<h3>Participants</h3><ul>';
            const names = formData.getAll('participant_name[]');
            const roles = formData.getAll('participant_role[]');
            names.forEach((name, index) => {
                previewHTML += `<li>${name} - ${roles[index]}</li>`;
            });
            previewHTML += '</ul>';
            
            previewContent.innerHTML = previewHTML;
            schoolSection.classList.remove('active');
            previewSection.classList.add('active');
        });

        editBtn.addEventListener('click', () => {
            previewSection.classList.remove('active');
            schoolSection.classList.add('active');
        });

        closeModal.addEventListener('click', () => {
            alertModal.style.display = 'none';
        });

        window.addEventListener('click', (event) => {
            if (event.target === alertModal) {
                alertModal.style.display = 'none';
            }
        });

        function showAlert(message) {
            alertMessage.textContent = message;
            alertModal.style.display = 'block';
        }

        // File size validation
        document.getElementById('school_logo').addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file && file.size > 5 * 1024 * 1024) {
                showAlert('File size must be less than 5MB.');
                event.target.value = '';
            }
        });
    </script>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration_type = $_POST['registration_type'];
    
    if ($registration_type === 'individual') {
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $state = $_POST['state'];
        
        // Send confirmation email
        $subject = 'Event Registration Confirmation';
        $message = "Dear $full_name,\n\nYour registration for the event has been submitted. An official invitation will be sent soon.\n\nDetails:\nName: $full_name\nEmail: $email\nPhone: $phone\nState: $state\n\nThank you!";
        $headers = 'From: noreply@yourdomain.com';
        
        mail($email, $subject, $message, $headers);
        
        echo '<script>showAlert("Registration submitted successfully! Confirmation email sent.");</script>';
    } elseif ($registration_type === 'school') {
        $school_name = $_POST['school_name'];
        $address = $_POST['school_address'];
        $email = $_POST['school_email'];
        $phone = $_POST['school_phone'];
        
        // Handle file upload
        if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $file_name = basename($_FILES['school_logo']['name']);
            $target_file = $upload_dir . $file_name;
            move_uploaded_file($_FILES['school_logo']['tmp_name'], $target_file);
        }
        
        $participants = [];
        if (isset($_POST['participant_name'])) {
            foreach ($_POST['participant_name'] as $index => $name) {
                $participants[] = [
                    'name' => $name,
                    'role' => $_POST['participant_role'][$index]
                ];
            }
        }
        
        // Send confirmation email
        $subject = 'School Event Registration Confirmation';
        $message = "Dear $school_name,\n\nYour school registration for the event has been submitted. An official invitation will be sent soon.\n\nDetails:\nSchool Name: $school_name\nAddress: $address\nEmail: $email\nPhone: $phone\n\nParticipants:\n";
        foreach ($participants as $participant) {
            $message .= "- {$participant['name']} ({$participant['role']})\n";
        }
        $message .= "\nThank you!";
        $headers = 'From: noreply@yourdomain.com';
        
        mail($email, $subject, $message, $headers);
        
        echo '<script>showAlert("School registration submitted successfully! Confirmation email sent.");</script>';
    }
}
?>