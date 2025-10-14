<!DOCTYPE html>
<html>

<head>
    <title>Edit SEO Page</title>
    <style>
        textarea,
        input {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }

        label {
            font-weight: bold;
        }

        .container {
            width: 70%;
            margin: 30px auto;
        }

        button {
            padding: 10px 20px;
            background: #2b5797;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Edit SEO for <?= ucfirst($page_name); ?> Page</h2>

        <form action="<?= site_url('game_seo/save_page'); ?>" method="post" style="text-align: left;">
            <input type="hidden" name="game_id" value="<?= $game_id; ?>">
            <input type="hidden" name="page_name" value="<?= $page_name; ?>">
            <input type="hidden" name="site_id" value="<?= $site_id; ?>">
            <label>Meta Header</label>
            <textarea name="meta_header" class="form-control mb-3" rows="6"><?= isset($page->meta_header) ? $page->meta_header : ''; ?></textarea>
            <label>Page Title</label>
            <input type="text" class="form-control mb-3" name="page_title" value="<?= isset($page->page_title) ? $page->page_title : ''; ?>">
            <label>Sub Heading</label>
            <input type="text" class="form-control mb-3" name="sub_heading" value="<?= isset($page->sub_heading) ? $page->sub_heading : ''; ?>">
            <label>Page HTML</label>
            <textarea name="page_html" class="form-control mb-3" rows="8"><?= isset($page->page_html) ? $page->page_html : ''; ?></textarea>
            <br>
            <button type="submit">Save</button>
        </form>
    </div>
</body>

</html>