<?php include './Public/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<body class="flex h-screen bg-gray-800">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="p-6 text-2xl font-bold border-b border-gray-700">Cloudinary</div>
        <nav class="flex-1 p-4">
            <ul class="space-y-2">
                <li><a href="index.php" class="block px-4 py-2 rounded bg-blue-600 hover:bg-blue-700">All Assets</a></li>
                <li><a href="Public/photos.php" class="block px-4 py-2 rounded bg-gray-800 hover:bg-blue-700">Photos</a></li>
                <li><a href="Public/videos.php" class="block px-4 py-2 rounded bg-gray-800 hover:bg-blue-700">Videos</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-auto">
        <section class="p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-white">
                    All Assets (<span id="assetCount">0</span>)
                </h1>
                <button id="uploadBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Upload File
                </button>
            </div>

            <!-- Loading Skeleton -->
            <div id="skeleton" class="grid grid-cols-4 lg:grid-cols-5 gap-4">
                <?php for ($i = 0; $i < 20; $i++): ?>
                    <div class="bg-gray-700 rounded-lg overflow-hidden animate-pulse">
                        <div class="aspect-square bg-gray-600"></div>
                        <div class="p-2">
                            <div class="h-3 bg-gray-600 rounded w-3/4 mb-2"></div>
                            <div class="h-2 bg-gray-600 rounded w-1/2"></div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- Photo Grid (hidden initially) -->
            <div id="photoGrid" class="hidden"></div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden flex flex-col items-center justify-center py-20 bg-white rounded-lg">
                <p class="text-xl text-gray-500 mb-2">No assets yet</p>
                <p class="text-sm text-gray-400">Upload your first file to get started!</p>
            </div>

            <!-- Upload Modal -->
            <div id="uploadModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
                    <form action="Public/form-upload.php" method="POST" enctype="multipart/form-data">
                        <label for="fileInput" class="block text-lg font-semibold mb-4 text-gray-700">
                            Upload your file
                        </label>
                        <input type="file" 
                               name="fileToUpload" 
                               id="fileInput"
                               accept="image/*,video/*"
                               required
                               class="block w-full text-sm text-gray-500 mb-6
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded file:border-0
                                      file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100">
                        <div class="flex gap-3">
                            <button type="submit" 
                                    class="flex-1 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                Submit
                            </button>
                            <button type="button" 
                                    id="closeBtn" 
                                    class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Hidden Delete Form -->
            <form id="deleteForm" action="Public/form-delete.php" method="POST" style="display: none;">
                <input type="hidden" name="public_id" id="deletePublicId">
                <input type="hidden" name="resource_type" id="deleteResourceType">
            </form>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const skeleton = document.getElementById('skeleton');
        const photoGrid = document.getElementById('photoGrid');
        const emptyState = document.getElementById('emptyState');
        const assetCount = document.getElementById('assetCount');
        const uploadBtn = document.getElementById('uploadBtn');
        const uploadModal = document.getElementById('uploadModal');
        const closeBtn = document.getElementById('closeBtn');

        // Load photos when page loads
        window.addEventListener('DOMContentLoaded', () => {
            loadPhotos();
        });

        // Function to fetch and display photos
        function loadPhotos() {
            // Show skeleton
            skeleton.classList.remove('hidden');
            photoGrid.classList.add('hidden');
            emptyState.classList.add('hidden');

            // Fetch photos from our PHP endpoint
            fetch('Public/fetch-photos.php')
                .then(response => response.json())
                .then(data => {
                    // Hide skeleton
                    skeleton.classList.add('hidden');

                    // Update count
                    assetCount.textContent = data.count;

                    if (data.photos.length === 0) {
                        // Show empty state
                        emptyState.classList.remove('hidden');
                    } else {
                        // Show photos
                        displayPhotos(data.photos);
                        photoGrid.classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error loading photos:', error);
                    skeleton.classList.add('hidden');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load photos. Please refresh the page.',
                        confirmButtonColor: '#dc2626'
                    });
                });
        }

        // Function to display photos
        function displayPhotos(photos) {
            const gridHTML = `
                <div class="grid grid-cols-4 lg:grid-cols-5 gap-4">
                    ${photos.map(photo => createPhotoCard(photo)).join('')}
                </div>
            `;
            photoGrid.innerHTML = gridHTML;
        }

        // Function to create individual photo card
        function createPhotoCard(photo) {
            const isImage = photo.resource_type === 'image';
            const isVideo = photo.resource_type === 'video';

            return `
                <div class="group relative bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="aspect-square overflow-hidden bg-gray-100">
                        ${isImage ? `
                            <img 
                                src="${photo.secure_url}" 
                                alt="Photo"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                loading="lazy">
                        ` : ''}
                        ${isVideo ? `
                            <div class="relative w-full h-full">
                                <video class="w-full h-full object-cover">
                                    <source src="${photo.secure_url}" type="video/mp4">
                                </video>
                                <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30">
                                    <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path>
                                    </svg>
                                </div>
                            </div>
                        ` : ''}
                    </div>
                    
                    <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button 
                            onclick="confirmDelete('${photo.public_id}', '${photo.resource_type}')"
                            class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-full shadow-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `;
        }

        // Upload success/error alerts
        <?php if (isset($_GET['upload']) && $_GET['upload'] === 'success'): ?>
            Swal.fire({
                icon: 'success',
                title: 'Upload Successful!',
                text: 'Your file has been uploaded to Cloudinary.',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location.href = 'index.php';
            });
        <?php endif; ?>
        
        <?php if (isset($_GET['delete']) && $_GET['delete'] === 'success'): ?>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Asset has been deleted from Cloudinary.',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                window.location.href = 'index.php';
            });
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '<?php echo htmlspecialchars($_GET['error']); ?>',
                confirmButtonColor: '#dc2626'
            });
        <?php endif; ?>

        // Upload modal
        uploadBtn.addEventListener('click', () => {
            uploadModal.classList.remove('hidden');
        });
        
        closeBtn.addEventListener('click', () => {
            uploadModal.classList.add('hidden');
        });

        uploadModal.addEventListener('click', (e) => {
            if (e.target === uploadModal) {
                uploadModal.classList.add('hidden');
            }
        });

        // Delete confirmation
        function confirmDelete(publicId, resourceType) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This asset will be permanently deleted from Cloudinary!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deletePublicId').value = publicId;
                    document.getElementById('deleteResourceType').value = resourceType;
                    document.getElementById('deleteForm').submit();
                }
            });
        }
    </script>
</body>

<?php include __DIR__ . '/Public/footer.php'; ?>