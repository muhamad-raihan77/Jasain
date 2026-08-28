<?php
session_start();

// Check if user is logged in and is a provider
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header('Location: ../user/login.php');
    exit();
}

require_once '../includes/config.php';

// Fetch provider's details
$provider_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ? AND role = 'provider'");
$stmt->execute([$provider_id]);
$provider = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Support - Provider Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <?php include 'components/header.php'; ?>
    
    <div class="flex">
        <?php include 'components/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">
                <div class="mb-8 text-center" data-aos="fade-down">
                    <h1 class="text-4xl font-bold text-gray-800 mb-3">How Can We Help?</h1>
                    <p class="text-gray-600 text-lg">We're here to help and answer any question you might have</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Quick Contact Cards with enhanced design -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 transform hover:scale-105 transition-all duration-300" data-aos="fade-up">
                            <div class="flex items-center mb-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center">
                                    <i class="fas fa-envelope text-white text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-800 text-lg">Email Support</h3>
                                    <p class="text-blue-600">support@jasain.com</p>
                                </div>
                            </div>
                            <a href="mailto:support@jasain.com" class="group flex items-center text-blue-600 hover:text-blue-800">
                                <span class="font-medium">Send email</span>
                                <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>

                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 transform hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                            <div class="flex items-center mb-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center">
                                    <i class="fab fa-whatsapp text-white text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-800 text-lg">WhatsApp</h3>
                                    <p class="text-green-600">+62 812-3456-7890</p>
                                </div>
                            </div>
                            <a href="https://wa.me/6281234567890" target="_blank" class="group flex items-center text-green-600 hover:text-green-800">
                                <span class="font-medium">Chat now</span>
                                <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>

                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 transform hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                            <div class="flex items-center mb-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center">
                                    <i class="fas fa-book text-white text-2xl"></i>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-800 text-lg">Help Center</h3>
                                    <p class="text-purple-600">Browse FAQs & Guides</p>
                                </div>
                            </div>
                            <a href="#" class="group flex items-center text-purple-600 hover:text-purple-800">
                                <span class="font-medium">View articles</span>
                                <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Enhanced Contact Form -->
                    <div class="md:col-span-2">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8" data-aos="fade-up" data-aos-delay="300">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Send us a message</h2>
                            <form id="supportForm" class="space-y-6">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Subject</label>
                                    <select name="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 hover:bg-white transition-colors duration-200">
                                        <option value="">Select a subject</option>
                                        <option value="account">Account Issues</option>
                                        <option value="service">Service Related</option>
                                        <option value="payment">Payment Issues</option>
                                        <option value="technical">Technical Support</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Priority</label>
                                    <div class="flex space-x-6">
                                        <label class="flex items-center cursor-pointer group">
                                            <input type="radio" name="priority" value="low" class="w-5 h-5 text-blue-600 focus:ring-blue-500">
                                            <span class="ml-2 text-sm text-gray-700 group-hover:text-blue-600">Low</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer group">
                                            <input type="radio" name="priority" value="medium" class="w-5 h-5 text-blue-600 focus:ring-blue-500" checked>
                                            <span class="ml-2 text-sm text-gray-700 group-hover:text-blue-600">Medium</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer group">
                                            <input type="radio" name="priority" value="high" class="w-5 h-5 text-blue-600 focus:ring-blue-500">
                                            <span class="ml-2 text-sm text-gray-700 group-hover:text-blue-600">High</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Message</label>
                                    <textarea name="message" rows="6" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 hover:bg-white transition-colors duration-200"
                                        placeholder="Describe your issue in detail..."></textarea>
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Attachments (optional)</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-500 transition-colors duration-200">
                                        <div class="space-y-2 text-center">
                                            <i class="fas fa-cloud-upload-alt text-blue-500 text-3xl mb-3"></i>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500">
                                                    <span>Upload a file</span>
                                                    <input id="file-upload" name="attachment" type="file" class="sr-only">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG, PDF up to 10MB</p>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" 
                                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-6 rounded-xl hover:from-blue-700 hover:to-indigo-700 transform hover:-translate-y-1 transition-all duration-300 font-semibold text-lg shadow-lg hover:shadow-xl">
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Enhanced Toast Notification -->
    <div id="toast" class="fixed bottom-4 right-4 bg-white rounded-xl shadow-xl border border-gray-100 p-4 transform translate-y-full opacity-0 transition-all duration-300">
        <div class="flex items-center">
            <i id="toastIcon" class="mr-3 text-xl"></i>
            <p id="toastMessage" class="text-sm font-medium"></p>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            const toastIcon = document.getElementById('toastIcon');

            toastMessage.textContent = message;
            
            if (type === 'success') {
                toastIcon.className = 'fas fa-check-circle text-green-500 mr-3 text-xl';
            } else {
                toastIcon.className = 'fas fa-exclamation-circle text-red-500 mr-3 text-xl';
            }

            toast.classList.remove('translate-y-full', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-full', 'opacity-0');
            }, 3000);
        }

        document.getElementById('supportForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            try {
                const formData = new FormData(this);
                const response = await fetch('actions/submit_support_ticket.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                if (data.success) {
                    showToast('Support ticket submitted successfully');
                    this.reset();
                } else {
                    showToast(data.message || 'Failed to submit support ticket', 'error');
                }
            } catch (error) {
                showToast('An error occurred', 'error');
            }
        });

        // File upload preview
        const fileUpload = document.getElementById('file-upload');
        fileUpload.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                const fileInfo = document.querySelector('.text-xs.text-gray-500');
                fileInfo.textContent = `Selected file: ${fileName}`;
            }
        });
    </script>
</body>
</html>