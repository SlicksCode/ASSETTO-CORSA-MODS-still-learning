<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASSETTO CORSA MODS</title>
    <style>
        body {
            background-color: #121212;
        }
        .conteiner{
            color: red;
        }
        .head{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-content: center;
            color: red;
        }
        .head-text{
            display: flex;
            justify-content: center;
        }
        .head-search{
            display: flex;
            justify-content: center;
        }
        .input {
            width: 100%;
            max-width: 20vw;
            height: 2.5vh;
            padding: 1vh;
            border-radius: 1vh;
            border: 1.5px solid lightgrey;
            outline: none;
            transition: all 0.2s cubic-bezier(0.19, 1, 0.22, 1);
            box-shadow: 0px 0px 20px -18px;
            margin-bottom: 20vw;
        }

        .input:hover {
            transform: translateY(-1px);
            border-color: red;
            box-shadow: 0 4px 8px rgba(255, 0, 0.25)
        }

        .input:active {
            transform: scale(0.95);
        }

        .input:focus {
            border: 0.1vw solid red;
        }
        .content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(10vh, 1fr));
            gap: 1.6vh;
        }
        .content-smth {
            color: red;
            background: black;
            border-radius: 0.8vw;
            text-align: center;
            cursor: pointer;
            border: 0.01vw solid #222222;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        .content-smth:hover{
            transform: translateY(-4px);
            border-color: red;
            box-shadow: 0 8px 18px rgba(255, 0, 0.25)
        }
        .content-smth:active {
            transform: scale(1.2);
        }
        .content-img img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0.6vw;
        }
        .content-info{
            width: 100%;
            height: 10vh;
            justify-content: center;
            align-content: center;
            object-fit: cover;
            background-color: #222222;
            border-radius: 0.2vw;
            border: 0.01vw solid #333333;
        }
        .content-info h2{
            margin-top: 0.01vh;
        }
        .end {
            display: flex;
            justify-content: center;
            margin-top: 10vw;
            color: red;
        }
    </style>
</head>
<body>
    <div class="conteiner">
    <div class="head">
    <div class="head-text">
        <h1>ASSETTO CORSA</h1>
    </div>
    <div class="head-search">
        <input placeholder="Searth the internet..." type="text" name="text" class="input">
    </div>
    </div>
    <div class="content">
    <div class="content-smth" onclick="window.location='car_1.php';">
        <div class="content-img">
        <img src="https://cdn.assettoworld.com/asw/c235692bd4a7bb120dc98f1d9b36d8fd/9nepe_porsche_992_gt3_r_evo/SEVSQkVSVEggMTJIIE1VR0VMTE8gMjAyNg%3D%3D/preview1.jpg?c=1794317391"></img>
    </div>
        <div class="content-info">
            <h2>Porsche 992 GT3 R EVO</h2>
        </div>
    </div>
    <div class="content-smth" onclick="window.location='car_2.php';">
        <div class="content-img">
        <img src="https://cdn.assettoworld.com/asw/b1adaaa84b64557c46868f34163b22cf/swerv_bmw_m4_competition_2021_track_build/MDdfbG9uZ19iZWFjaF9ibHVlX21ldGFsbGlj/preview1.jpg?c=1795526112"></img>
    </div>
        <div class="content-info">
            <h2>BMW M4 Competition (G82)</h2>
        </div>
    </div>
    <div class="content-smth" onclick="window.location='car_3.php';">
        <div class="content-img">
        <img src="https://cdn.assettoworld.com/asw/48751dbfb6435ba37784b88d6f65ff6c/rcktourbillonpublic/MV9JdGFsaWFuIFJlZCBOb2N0dXJuZQ%3D%3D/preview1.jpg?c=1795604728"></img>
    </div>
        <div class="content-info">
            <h2>Bugatti Tourbillon</h2>
        </div>
    </div>
    <div class="content-smth" onclick="window.location='car_4.php';">
        <div class="content-img">
        <img src="https://cdn.assettoworld.com/asw/36cea34a926dfeaa679aaad6e2d2dc12/honda_civic_eg6_tuned_egcu_spec/MQ%3D%3D/preview1.jpg?c=1795784940"></img>
    </div>
        <div class="content-info">
            <h2>Honda Civic EG6 Tuned | EGCU Spec</h2>
        </div>
    </div> 
    </div>
    <div class="end">
    <div class="end-smth">
        <h1>WORK IN PROGRESS</h1>
    </div>
    </div>
    </div>
</body>
</html>
