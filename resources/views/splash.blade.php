<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loading - Time Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .fade-in {
            animation: fadeIn 1s ease-out;
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        .loading-bar {
            background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 50%, #3b82f6 100%);
            background-size: 1000px 100%;
            animation: shimmer 2s linear infinite;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Main Loading Container -->
        <div class="glass-effect rounded-2xl p-12 text-center fade-in">
            <!-- Logo and Title -->
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-full mb-6 pulse">
                    <i class="fas fa-fingerprint text-4xl text-indigo-600"></i>
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">Time Attendance System</h1>
                <p class="text-xl text-indigo-100">Advanced Biometric Management</p>
            </div>
            
            <!-- Loading Progress -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm text-indigo-100">Loading System</span>
                    <span id="loadingPercent" class="text-sm font-semibold text-white">0%</span>
                </div>
                <div class="w-full bg-white/20 rounded-full h-3 overflow-hidden">
                    <div id="loadingBar" class="loading-bar h-full rounded-full transition-all duration-300 ease-out" style="width: 0%"></div>
                </div>
            </div>
            
            <!-- Loading Messages -->
            <div class="mb-8">
                <div id="loadingMessage" class="text-lg text-white font-medium">Initializing system...</div>
                <div class="flex justify-center space-x-2 mt-4">
                    <div class="w-2 h-2 bg-white rounded-full animate-bounce" style="animation-delay: 0s;"></div>
                    <div class="w-2 h-2 bg-white rounded-full animate-bounce" style="animation-delay: 0.2s;"></div>
                    <div class="w-2 h-2 bg-white rounded-full animate-bounce" style="animation-delay: 0.4s;"></div>
                </div>
            </div>
            
            <!-- System Features -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="glass-effect rounded-lg p-4 text-center">
                    <i class="fas fa-users text-2xl text-white mb-2"></i>
                    <p class="text-sm text-indigo-100">Employee Management</p>
                </div>
                <div class="glass-effect rounded-lg p-4 text-center">
                    <i class="fas fa-server text-2xl text-white mb-2"></i>
                    <p class="text-sm text-indigo-100">Device Integration</p>
                </div>
                <div class="glass-effect rounded-lg p-4 text-center">
                    <i class="fas fa-chart-line text-2xl text-white mb-2"></i>
                    <p class="text-sm text-indigo-100">Real-time Analytics</p>
                </div>
            </div>
            
            <!-- Status Indicator -->
            <div class="flex items-center justify-center space-x-2">
                <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                <span class="text-sm text-indigo-100">System Online</span>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-indigo-200 text-sm">
                <i class="fas fa-shield-alt mr-2"></i>
                Secure Biometric Authentication System
            </p>
            <p class="text-indigo-300 text-xs mt-2">
                © 2024 Time Attendance System. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        const loadingMessages = [
            'Initializing system...',
            'Loading authentication modules...',
            'Connecting to database...',
            'Loading user interface...',
            'Preparing dashboard...',
            'System ready!'
        ];
        
        let currentProgress = 0;
        let currentMessageIndex = 0;
        const loadingBar = document.getElementById('loadingBar');
        const loadingPercent = document.getElementById('loadingPercent');
        const loadingMessage = document.getElementById('loadingMessage');
        
        function updateProgress() {
            if (currentProgress <= 100) {
                loadingBar.style.width = currentProgress + '%';
                loadingPercent.textContent = currentProgress + '%';
                
                // Update message at specific intervals
                if (currentProgress === 20) {
                    currentMessageIndex = 1;
                } else if (currentProgress === 40) {
                    currentMessageIndex = 2;
                } else if (currentProgress === 60) {
                    currentMessageIndex = 3;
                } else if (currentProgress === 80) {
                    currentMessageIndex = 4;
                } else if (currentProgress === 100) {
                    currentMessageIndex = 5;
                }
                
                loadingMessage.textContent = loadingMessages[currentMessageIndex];
                
                // Increment progress
                currentProgress += 2;
                
                // Continue loading
                setTimeout(updateProgress, 50);
            } else {
                // Redirect to login page when complete
                setTimeout(() => {
                    window.location.href = '/login';
                }, 1000);
            }
        }
        
        // Start loading animation
        setTimeout(updateProgress, 500);
        
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to feature cards
            const featureCards = document.querySelectorAll('.glass-effect.rounded-lg');
            featureCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.transition = 'all 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
