<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php $data = ['first', 'second'] ?>
    <?php foreach ($data as $item) : ?>
        <label for="a">

            <select name="a" id="a">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
        </label>
        <div class="border p-2"><?= $item ?></div>
    <?php endforeach ?>

</body>

<script>
    let s = document.querySelectorAll('#a')

    s.forEach((ele) => {
        ele.addEventListener('change',(e) => change(e))
    })

    function change(e) {
        console.log(e.target.previousElementSibling);

    }
</script>

</html>