<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ThChess</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            width: 100%;
            height: 100%;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #eeeeee;
        }

        #board {
            width: 640px;
            height: 640px;

            display: grid;
            grid-template-columns: repeat(8, 80px);
            grid-template-rows: repeat(8, 80px);

            box-sizing: content-box;

            border: 8px solid #3f7474;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.30);
        }

        .square {
            width: 80px;
            height: 80px;
        }

        .light {
            background-color: #ade0e0;
        }

        .dark {
            background-color: #579b9b;
        }
    </style>
</head>

<body>

<div id="board">

    <!-- 8 -->
    <div class="square light" data-square="a8"></div>
    <div class="square dark"  data-square="b8"></div>
    <div class="square light" data-square="c8"></div>
    <div class="square dark"  data-square="d8"></div>
    <div class="square light" data-square="e8"></div>
    <div class="square dark"  data-square="f8"></div>
    <div class="square light" data-square="g8"></div>
    <div class="square dark"  data-square="h8"></div>

    <!-- 7 -->
    <div class="square dark"  data-square="a7"></div>
    <div class="square light" data-square="b7"></div>
    <div class="square dark"  data-square="c7"></div>
    <div class="square light" data-square="d7"></div>
    <div class="square dark"  data-square="e7"></div>
    <div class="square light" data-square="f7"></div>
    <div class="square dark"  data-square="g7"></div>
    <div class="square light" data-square="h7"></div>

    <!-- 6 -->
    <div class="square light" data-square="a6"></div>
    <div class="square dark"  data-square="b6"></div>
    <div class="square light" data-square="c6"></div>
    <div class="square dark"  data-square="d6"></div>
    <div class="square light" data-square="e6"></div>
    <div class="square dark"  data-square="f6"></div>
    <div class="square light" data-square="g6"></div>
    <div class="square dark"  data-square="h6"></div>

    <!-- 5 -->
    <div class="square dark"  data-square="a5"></div>
    <div class="square light" data-square="b5"></div>
    <div class="square dark"  data-square="c5"></div>
    <div class="square light" data-square="d5"></div>
    <div class="square dark"  data-square="e5"></div>
    <div class="square light" data-square="f5"></div>
    <div class="square dark"  data-square="g5"></div>
    <div class="square light" data-square="h5"></div>

    <!-- 4 -->
    <div class="square light" data-square="a4"></div>
    <div class="square dark"  data-square="b4"></div>
    <div class="square light" data-square="c4"></div>
    <div class="square dark"  data-square="d4"></div>
    <div class="square light" data-square="e4"></div>
    <div class="square dark"  data-square="f4"></div>
    <div class="square light" data-square="g4"></div>
    <div class="square dark"  data-square="h4"></div>

    <!-- 3 -->
    <div class="square dark"  data-square="a3"></div>
    <div class="square light" data-square="b3"></div>
    <div class="square dark"  data-square="c3"></div>
    <div class="square light" data-square="d3"></div>
    <div class="square dark"  data-square="e3"></div>
    <div class="square light" data-square="f3"></div>
    <div class="square dark"  data-square="g3"></div>
    <div class="square light" data-square="h3"></div>

    <!-- 2 -->
    <div class="square light" data-square="a2"></div>
    <div class="square dark"  data-square="b2"></div>
    <div class="square light" data-square="c2"></div>
    <div class="square dark"  data-square="d2"></div>
    <div class="square light" data-square="e2"></div>
    <div class="square dark"  data-square="f2"></div>
    <div class="square light" data-square="g2"></div>
    <div class="square dark"  data-square="h2"></div>

    <!-- 1 -->
    <div class="square dark"  data-square="a1"></div>
    <div class="square light" data-square="b1"></div>
    <div class="square dark"  data-square="c1"></div>
    <div class="square light" data-square="d1"></div>
    <div class="square dark"  data-square="e1"></div>
    <div class="square light" data-square="f1"></div>
    <div class="square dark"  data-square="g1"></div>
    <div class="square light" data-square="h1"></div>

</div>

</body>
</html>