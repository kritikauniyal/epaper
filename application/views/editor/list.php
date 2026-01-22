<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ePaper Designer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
            min-height: 100vh;
            color: #1f2a37;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .header {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        
        .header h1 {
            font-size: 1.8rem;
            margin: 0;
            color: #111827;
        }
        
        .header p {
            font-size: 0.95rem;
            color: #6b7280;
        }

        .header-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Epaper List Grid */
        .epapers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        /* Epaper Card */
        .epaper-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            border: 1px solid #edf0f5;
        }
        
        .epaper-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(17, 24, 39, 0.12);
        }
        
        .epaper-thumbnail {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .epaper-title {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .epaper-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
        }
        
        .epaper-actions {
            display: flex;
            gap: 10px;
        }
        
        /* Buttons */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #2563eb;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .btn-danger {
            background: #f44336;
            color: white;
        }
        
        .btn-danger:hover {
            background: #d32f2f;
        }
        
        /* Create New Button */
        .create-new {
            background: #111827;
            color: white;
            padding: 12px 24px;
            font-size: 1.1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: block;
            transition: all 0.3s ease;
        }
        
        .create-new:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(17, 24, 39, 0.2);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .epapers-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
        
        /* Loading */
        .loading {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.08);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .header-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1>ePaper Designer</h1>
                <p>Create, edit, and manage your digital newspapers</p>
            </div>
            <div class="header-actions">
                <button class="create-new" onclick="openCreateEpaperModal()">
                    <i class="fa fa-plus"></i> Create New Epaper
                </button>
            </div>
        </div>
        
        <!-- Epaper List -->
        <div id="epapersList">
            <div class="loading">
                <i class="fa fa-spinner fa-spin fa-3x"></i>
                <p>Loading your epapers...</p>
            </div>
        </div>
        
    </div>

    <div id="createEpaperModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:#fff; width:420px; max-width:90%; padding:20px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.2);">
            <h3 style="margin-bottom:15px;">Create New Epaper</h3>
            <div style="margin-bottom:10px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Name</label>
                <input id="epaperNameInput" type="text" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:6px;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">Date</label>
                <input id="epaperDateInput" type="date" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:6px;">
            </div>
            <div style="margin-bottom:10px;">
                <label style="display:block; margin-bottom:6px; font-weight:bold;">District</label>
                <select id="epaperDistrictInput" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:6px;">
                    <option value="">Select District</option>
                    <option value="Araria">Araria</option>
                    <option value="Arwal">Arwal</option>
                    <option value="Aurangabad">Aurangabad</option>
                    <option value="Banka">Banka</option>
                    <option value="Begusarai">Begusarai</option>
                    <option value="Bhagalpur">Bhagalpur</option>
                    <option value="Bhojpur">Bhojpur</option>
                    <option value="Buxar">Buxar</option>
                    <option value="Darbhanga">Darbhanga</option>
                    <option value="East Champaran">East Champaran</option>
                    <option value="Gaya">Gaya</option>
                    <option value="Gopalganj">Gopalganj</option>
                    <option value="Jamui">Jamui</option>
                    <option value="Jehanabad">Jehanabad</option>
                    <option value="Kaimur">Kaimur</option>
                    <option value="Katihar">Katihar</option>
                    <option value="Khagaria">Khagaria</option>
                    <option value="Kishanganj">Kishanganj</option>
                    <option value="Lakhisarai">Lakhisarai</option>
                    <option value="Madhepura">Madhepura</option>
                    <option value="Madhubani">Madhubani</option>
                    <option value="Munger">Munger</option>
                    <option value="Muzaffarpur">Muzaffarpur</option>
                    <option value="Nalanda">Nalanda</option>
                    <option value="Nawada">Nawada</option>
                    <option value="Patna">Patna</option>
                    <option value="Purnia">Purnia</option>
                    <option value="Rohtas">Rohtas</option>
                    <option value="Saharsa">Saharsa</option>
                    <option value="Samastipur">Samastipur</option>
                    <option value="Saran">Saran</option>
                    <option value="Sheikhpura">Sheikhpura</option>
                    <option value="Sheohar">Sheohar</option>
                    <option value="Sitamarhi">Sitamarhi</option>
                    <option value="Siwan">Siwan</option>
                    <option value="Supaul">Supaul</option>
                    <option value="Vaishali">Vaishali</option>
                    <option value="West Champaran">West Champaran</option>
                </select>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:15px;">
                <button class="btn btn-secondary" onclick="closeCreateEpaperModal()">Cancel</button>
                <button class="btn btn-primary" onclick="submitCreateEpaper()">Save & Open</button>
            </div>
        </div>
    </div>

    <script>
        // Load epapers on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadEpapers();
        });
        
        const editorUserId = "<?= $this->session->userdata('user_id'); ?>";
        
        function loadEpapers() {
            const container = document.getElementById('epapersList');

            $.ajax({
                url: '<?= base_url('Editor/get_epapers'); ?>',
                type: 'GET',
                dataType: 'json',
                success: function(epapers) {
                    if (!epapers || epapers.length === 0) {
                        container.innerHTML = `
                            <div class="empty-state">
                                <i class="fa fa-newspaper-o"></i>
                                <h2>No epapers yet</h2>
                                <p>Create your first epaper to get started!</p>
                            </div>
                        `;
                        return;
                    }

                    container.innerHTML = `
                        <div class="epapers-grid">
                            ${epapers.map(epaper => `
                                <div class="epaper-card">
                                    <h3 class="epaper-title">${epaper.name}</h3>
                                    <div class="epaper-meta">
                                        <span>Created: ${epaper.date}</span>
                                        <span>${epaper.pages} page${epaper.pages > 1 ? 's' : ''}</span>
                                    </div>
                                    <div class="epaper-actions">
                                        <button class="btn btn-primary" onclick="editEpaper('${epaper.id}')">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-secondary" onclick="previewEpaper('${epaper.id}')">
                                            <i class="fa fa-eye"></i> Preview
                                        </button>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                },
                error: function() {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i class="fa fa-exclamation-triangle"></i>
                            <h2>Failed to load epapers</h2>
                            <p>Please refresh and try again.</p>
                        </div>
                    `;
                }
            });
        }
        
        function openCreateEpaperModal() {
            const modal = document.getElementById('createEpaperModal');
            const dateInput = document.getElementById('epaperDateInput');
            const today = new Date().toISOString().split('T')[0];
            dateInput.value = today;
            modal.style.display = 'flex';
        }

        function closeCreateEpaperModal() {
            document.getElementById('createEpaperModal').style.display = 'none';
        }

        function submitCreateEpaper() {
            const epaperName = document.getElementById('epaperNameInput').value.trim();
            const epaperDate = document.getElementById('epaperDateInput').value;
            const epaperDistrict = document.getElementById('epaperDistrictInput').value.trim();
            if (!epaperName) {
                alert('Please enter an epaper name.');
                return;
            }

            $.ajax({
                url: '<?= base_url('Editor/create_epaper'); ?>',
                type: 'POST',
                dataType: 'json',
                data: { name: epaperName, date: epaperDate, district: epaperDistrict, uid: editorUserId },
                success: function(res) {
                    if (!res || res.status !== 'success') {
                        alert('Failed to create epaper.');
                        return;
                    }
                    closeCreateEpaperModal();
                    loadEpapers();
                    editEpaper(res.ep_id);
                },
                error: function() {
                    alert('Failed to create epaper.');
                }
            });
        }
        
        function editEpaper(epId) {
            // Open editor in new tab
            window.open('<?= site_url("Editor/pc_view") ?>' + '?ep_id=' + encodeURIComponent(epId), '_blank');
            
            // Alternative: Open in popup
            // openEditorPopup(epId, draftFile, adapterFile);
        }
        
        function openEditorPopup(epId, draftFile, adapterFile) {
            const width = window.screen.width * 0.9;
            const height = window.screen.height * 0.9;
            const left = (window.screen.width - width) / 2;
            const top = (window.screen.height - height) / 2;
            window.open('<?= site_url("Editor/pc_view/") ?>' + id, '_blank')
            // window.open(
            //     `pc_view.php?ep_id=${epId}&draft=${draftFile}&adapter=${adapterFile}`,
            //     'EpaperEditor',
            //     `width=${width},height=${height},left=${left},top=${top},scrollbars=yes,resizable=yes`
            // );
        }
        
        function previewEpaper(epId) {
            // Open editor in export mode
            window.open('<?= site_url("Editor/pc_view") ?>' + `?ep_id=${encodeURIComponent(epId)}&export=1`, '_blank');
        }
        
        // Function to handle editor return (if needed)
        function onEditorSave(epId, data) {
            console.log('Editor saved:', epId, data);
            // Update epaper list if needed
            loadEpapers();
        }
    </script>
</body>
</html>