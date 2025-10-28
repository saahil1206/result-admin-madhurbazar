<!DOCTYPE html>
<html>

<head>
    <title>Game SEO List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f9fc;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
            background: #f0f0f0;
            padding: 12px;
            border-radius: 5px;
        }

        form {
            text-align: center;
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            margin-right: 5px;
        }

        select {
            padding: 6px 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background: #f4f4f4;
        }

        a.button {
            display: inline-block;
            padding: 6px 12px;
            text-decoration: none;
            background: #007bff;
            color: #fff;
            border-radius: 3px;
            margin: 2px;
            font-size: 14px;
        }

        a.button:hover {
            background: #0056b3;
        }

        /* --- Modal Styling (Old Look with Small Improvements) --- */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: all 0.2s ease;
        }

        .modal-content {
            background: #fff;
            padding: 20px;
            width: 70%;
            max-height: 85%;
            overflow-y: auto;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: fadeIn 0.3s ease;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .close-btn {
            background: #d9534f;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }

        .close-btn:hover {
            background: #c9302c;
        }

        #modalContentArea {
            margin-top: 10px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>

    <h2>Game SEO List</h2>
    <form method="get" action="<?= site_url('Admin/game_seo_view'); ?>">
        <label>Select Site:</label>
        <select name="site_id" onchange="this.form.submit()">
            <?php foreach ($sites as $site) {
                $selected = ($selected_site == $site->id) ? 'selected' : '';
                echo "<option value='{$site->id}' $selected>{$site->name}</option>";
            } ?>
        </select>
    </form>
    <table>
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Bazar Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($games)) {
                $sr_no = 1;
                foreach ($games as $game) { ?>
                    <tr>
                        <td><?= $sr_no++; ?></td>
                        <td><?= $game->bazar_name ?></td>
                        <td>
                            <a href="javascript:void(0);" class="button"
                                onclick="openModal('<?= site_url('game_seo/edit_page/' . $game->id . '/jodi/' . $selected_site); ?>', 'Edit Jodi - <?= $game->bazar_name ?>')">
                                Edit Jodi
                            </a>
                            <a href="javascript:void(0);" class="button"
                                onclick="openModal('<?= site_url('game_seo/edit_page/' . $game->id . '/pana/' . $selected_site); ?>', 'Edit Pana - <?= $game->bazar_name ?>')">
                                Edit Pana
                            </a>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="3">No games found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>Page Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Home Page</td>
                <td>
                    <a href="javascript:void(0);" class="button"
                        onclick="openModal('<?= site_url('game_seo/edit_page/0/home/' . $selected_site); ?>', 'Edit Home Page SEO')">
                        Edit
                    </a>
            </tr>
            <tr>
                <td>2</td>
                <td>About Us</td>
                <td>
                    <a href="javascript:void(0);" class="button"
                        onclick="openModal('<?= site_url('game_seo/edit_page/0/about-us/' . $selected_site); ?>', 'Edit About Us Page SEO')">
                        Edit
                    </a>
            </tr>
            <tr>
                <td>3</td>
                <td>Term & Condition</td>
                <td>
                    <a href="javascript:void(0);" class="button"
                        onclick="openModal('<?= site_url('game_seo/edit_page/0/term-condition/' . $selected_site); ?>', 'Edit Term Condition Page SEO')">
                        Edit
                    </a>
            </tr>
            <tr>
                <td>4</td>
                <td>Privacy Policy</td>
                <td>
                    <a href="javascript:void(0);" class="button"
                        onclick="openModal('<?= site_url('game_seo/edit_page/0/privacy-policy/' . $selected_site); ?>', 'Edit Privacy Policy Page SEO')">
                        Edit
                    </a>
            </tr>
        </tbody>
    </table>
    <!-- Modal -->
    <div id="seoModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">SEO Edit</h3>
                <button class="close-btn" onclick="closeModal()">Close</button>
            </div>
            <div id="modalContentArea">Loading...</div>
        </div>
    </div>

    <script>
        function openModal(url, title) {
            document.getElementById('seoModal').style.display = 'flex';
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalContentArea').innerHTML = 'Loading...';

            fetch(url)
                .then(res => res.text())
                .then(html => document.getElementById('modalContentArea').innerHTML = html)
                .catch(err => document.getElementById('modalContentArea').innerHTML = '<p style="color:red;">Error loading content.</p>');
        }

        function closeModal() {
            document.getElementById('seoModal').style.display = 'none';
        }
    </script>
</body>

</html>