<!DOCTYPE html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="form.css">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css"
        integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
</head>

<body>
    <header>
        <!-- place navbar here -->
    </header>
    <main>
        <div class="box">
            <div class="container">
                <div class="row text-center">
                    <div class="col-5 img">
                        <img
                            src="images.jpg"
                            alt="office"
                            height="300px"
                            width="300px"
                            class="a1" />
                    </div>
                    <div class="col-7 form">
                        <form action="form2.php" method="post" class="mt-3">
                            <h1
                                style="
                    font-family: 'Times New Roman', Times, serif;
                    font-weight: bolder;
                  ">
                                Login Here
                            </h1>
                            <div class="input-group flex-nowrap mt-3 p-1">
                                <span class="input-group-text" id="addon-wrapping"><i class="bi bi-person-fill"></i></span>
                                <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Username"
                                    name="uname" />
                            </div>
                            <div class="input-group flex-nowrap mt-2 p-1">
                                <span class="input-group-text" id="addon-wrapping"><i class="bi bi-envelope-fill"></i></span>
                                <input
                                    type="email"
                                    class="form-control"
                                    placeholder="Email"
                                    name="email" />
                            </div>
                            <div class="input-group flex-nowrap mt-2 p-1">
                                <span class="input-group-text" id="addon-wrapping"><i class="bi bi-eye-fill"></i></span>
                                <input
                                    type="password"
                                    class="form-control"
                                    placeholder="Password"
                                    name="password" />
                            </div>
                            <div class="gender mt-2 p-1 text-start" style="font-size: 20px">
                                Gender :
                                <label>
                                    <input type="radio" name="gender" value="male" /> Male
                                </label>

                                <label>
                                    <input type="radio" name="gender" value="female" /> Female
                                </label>
                            </div>

                            <div class="hobby mt-2 p-1 text-start" style="font-size: 20px">
                                Hobby :
                                <label>
                                    <input type="checkbox" name="hobby[]" value="reading" />
                                    Reading
                                </label>

                                <label>
                                    <input type="checkbox" name="hobby[]" value="traveling" />
                                    Traveling
                                </label>

                                <label>
                                    <input type="checkbox" name="hobby[]" value="sports" /> Sports
                                </label>
                            </div>
                            <div class="Age mt-1 p-1 text-start" style="font-size: 20px">
                                Age :
                                <select
                                    class="form-select mt-1"
                                    aria-label="Default select example"
                                    name="age">
                                    <option selected></option>
                                    <option value="9-14">9-14</option>
                                    <option value="14-21">14-21</option>
                                    <option value="21-30">21-30</option>
                                </select>
                            </div>
                            <input
                                type="submit"
                                class="btn btn-primary m-3 p-3"
                                value="Submit"
                                name="submit">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>