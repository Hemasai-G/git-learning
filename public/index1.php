<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iiitihas universal - Technology for a Better Future</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f172a; /* A dark blue slate background */
        }

        .glass-header {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-bg {
            background: linear-gradient(-45deg, #4f46e5, #7c3aed, #0ea5e9, #22d3ee);
            background-size: 400% 400%;
            animation: gradient-animation 15s ease infinite;
        }

        @keyframes gradient-animation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .text-glow {
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5), 0 0 20px rgba(255, 255, 255, 0.3);
        }
        
        .card-3d {
            background-color: #1e293b; /* slate-800 */
            border: 1px solid #334155; /* slate-700 */
            transition: all 0.3s ease-in-out;
            transform-style: preserve-3d;
        }

        .card-3d:hover {
            transform: perspective(1000px) rotateX(10deg) rotateY(-5deg) scale(1.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border-color: #4f46e5;
        }

        .tag-3d {
            background-color: #334155; /* slate-700 */
            border: 1px solid #475569; /* slate-600 */
            box-shadow: inset 0 2px 4px 0 rgba(0,0,0,0.2);
            transition: all 0.2s ease-out;
        }
        
        .tag-3d:hover {
            background-color: #4f46e5;
            color: #fff;
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
        }

    </style>
<script type="importmap">
{
  "imports": {
    "react": "https://aistudiocdn.com/react@^19.1.1",
    "react/": "https://aistudiocdn.com/react@^19.1.1/",
    "react-dom/": "https://aistudiocdn.com/react-dom@^19.1.1/"
  }
}
</script>
</head>
<body class="bg-slate-900 text-gray-200">

    <!-- Header -->
    <header class="glass-header sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-white">iiitihas universal</h1>
            <div class="space-x-8 hidden md:flex">
                <a href="#home" class="text-gray-300 hover:text-white transition">Home</a>
                <a href="#services" class="text-gray-300 hover:text-white transition">Services</a>
                <a href="#internships" class="text-gray-300 hover:text-white transition">Internships</a>
                <a href="#mission" class="text-gray-300 hover:text-white transition">Our Mission</a>
            </div>
        </nav>
    </header>

    <!-- Home/Hero Section -->
    <section id="home" class="relative text-center py-20 md:py-32 hero-bg text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="container mx-auto px-6 relative z-10">
            <h2 class="text-4xl md:text-6xl font-bold mb-4 text-glow">Empowering Talent, Inspiring Change</h2>
            <p class="text-lg md:text-xl mb-8 max-w-3xl mx-auto text-gray-200">We provide cutting-edge training and development services, dedicating our profits to feeding those in need.</p>
            
            <div class="group" style="perspective: 1000px;">
                <div id="video-container" class="mt-12 aspect-video max-w-4xl mx-auto bg-slate-900/50 rounded-lg shadow-2xl flex items-center justify-center min-h-[250px] border border-slate-700 transition-transform duration-500 group-hover:transform group-hover:rotate-x-8 group-hover:scale-105">
                     <div class="text-center p-4">
                        <svg class="animate-spin h-8 w-8 text-white mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p id="loading-text" class="font-medium text-gray-300">Generating a special video for you...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20">
        <div class="container mx-auto px-6 text-center">
            <h3 class="text-3xl font-bold mb-2 text-white">Our Software Services</h3>
            <p class="text-gray-400 mb-12">Building digital solutions for a better tomorrow.</p>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="card-3d p-8 rounded-lg text-left">
                    <h4 class="text-xl font-bold mb-2 text-indigo-400">Web Development</h4>
                    <p class="text-gray-300">Creating responsive, modern, and high-performance websites.</p>
                </div>
                <div class="card-3d p-8 rounded-lg text-left">
                    <h4 class="text-xl font-bold mb-2 text-indigo-400">E-commerce Solutions</h4>
                    <p class="text-gray-300">Developing powerful online stores to grow your business.</p>
                </div>
                <div class="card-3d p-8 rounded-lg text-left">
                    <h4 class="text-xl font-bold mb-2 text-indigo-400">App Development</h4>
                    <p class="text-gray-300">Building intuitive mobile applications for iOS and Android.</p>
                </div>
                <div class="card-3d p-8 rounded-lg text-left">
                    <h4 class="text-xl font-bold mb-2 text-indigo-400">Business Data Analysis</h4>
                    <p class="text-gray-300">Unlocking insights from your data to drive strategic decisions.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Internships Section -->
    <section id="internships" class="py-20 bg-slate-900/50">
        <div class="container mx-auto px-6 text-center">
            <h3 class="text-3xl font-bold mb-2 text-white">Internship Domains</h3>
            <p class="text-gray-400 mb-12">Gain real-world experience in the most in-demand technologies.</p>
            <div class="flex flex-wrap justify-center gap-4 max-w-4xl mx-auto">
                <span class="tag-3d text-gray-200 text-sm font-medium px-4 py-2 rounded-lg">Python</span>
                <span class="tag-3d text-gray-200 text-sm font-medium px-4 py-2 rounded-lg">Java Full Stack</span>
                <span class="tag-3d text-gray-200 text-sm font-medium px-4 py-2 rounded-lg">Data Analytics</span>
                <span class="tag-3d text-gray-200 text-sm font-medium px-4 py-2 rounded-lg">Data Science</span>
                <span class="tag-3d text-gray-200 text-sm font-medium px-4 py-2 rounded-lg">SAP</span>
                <span class="tag-3d text-gray-200 text-sm font-medium px-4 py-2 rounded-lg">Snowflake</span>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section id="mission" class="py-20">
        <div class="container mx-auto px-6 text-center">
             <div class="max-w-3xl mx-auto bg-slate-800/50 p-10 rounded-xl border border-slate-700 shadow-lg">
                <h3 class="text-3xl font-bold mb-4 text-white">Our Mission</h3>
                <p class="text-gray-300 leading-relaxed">Our main motive is to uplift our community. All profits generated from our services are dedicated to donating food and providing support to people in need. When you work with us, you're not just building technology; you're helping build a better world.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900/50 border-t border-slate-800 py-8">
        <div class="container mx-auto px-6 text-center text-gray-400">
            <p>&copy; 2024 iiitihas universal. All rights reserved.</p>
        </div>
    </footer>

    <script type="module">
        // Ensure the API key is available in the environment
        if (!process.env.API_KEY) {
            document.getElementById('video-container').innerHTML = `
                <div class="text-center text-red-300 p-4 rounded-lg">
                    <p class="font-bold">Configuration Error</p>
                    <p>API_KEY is not configured. Please contact the site administrator.</p>
                </div>`;
        } else {
            // Import GenAI SDK from a CDN
            import { GoogleGenAI } from "https://esm.run/@google/genai";

            const API_KEY = process.env.API_KEY;
            const ai = new GoogleGenAI({ apiKey: API_KEY });

            const videoContainer = document.getElementById('video-container');
            const loadingText = document.getElementById('loading-text');

            const loadingMessages = [
                "Generating a special video for you...",
                "Crafting the pixels...",
                "Composing the story...",
                "This can take a few minutes, good things are worth the wait!",
                "Almost there...",
            ];

            let messageIndex = 0;
            const messageInterval = setInterval(() => {
                if (loadingText) {
                    messageIndex = (messageIndex + 1) % loadingMessages.length;
                    loadingText.textContent = loadingMessages[messageIndex];
                }
            }, 4000);

            async function generateAndDisplayVideo() {
                try {
                    if (loadingText) loadingText.textContent = loadingMessages[0];
                    const prompt = "A short, inspiring cinematic video for 'iiitihas universal'. It showcases diverse students collaborating and learning skills like Python, Java, and data analytics. Scenes of developers creating modern websites and apps. The video culminates with scenes of the company donating food to underprivileged people, with smiles and hope. The overall tone is about using technology for education and social good. No text overlay.";

                    let operation = await ai.models.generateVideos({
                        model: 'veo-2.0-generate-001',
                        prompt: prompt,
                        config: {
                            numberOfVideos: 1
                        }
                    });

                    while (!operation.done) {
                        await new Promise(resolve => setTimeout(resolve, 10000));
                        operation = await ai.operations.getVideosOperation({ operation: operation });
                    }

                    clearInterval(messageInterval);

                    const downloadLink = operation.response?.generatedVideos?.[0]?.video?.uri;

                    if (!downloadLink) {
                        throw new Error('Video generation failed, no download link found.');
                    }

                    const videoResponse = await fetch(`${downloadLink}&key=${API_KEY}`);
                    if (!videoResponse.ok) {
                        throw new Error(`Failed to download video: ${videoResponse.statusText}`);
                    }
                    const videoBlob = await videoResponse.blob();
                    const videoUrl = URL.createObjectURL(videoBlob);

                    videoContainer.innerHTML = `
                        <video class="w-full h-full object-cover rounded-lg shadow-2xl" autoplay loop muted playsinline>
                            <source src="${videoUrl}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    `;

                } catch (error) {
                    console.error('Error generating video:', error);
                    clearInterval(messageInterval);
                    videoContainer.innerHTML = `<div class="text-center text-red-300 bg-red-900/50 p-4 rounded-lg">
                        <p class="font-bold">Sorry, we couldn't create the video right now.</p>
                        <p class="text-sm mt-1">${error.message}</p>
                    </div>`;
                }
            }

            generateAndDisplayVideo();
        }
    </script>
</body>
</html>