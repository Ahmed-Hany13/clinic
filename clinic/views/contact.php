<?php include_once __DIR__ . "/layouts/header.php"; ?>
<title>Contact Us</title>

<div class="container">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4">
        <ol class="breadcrumb justify-content-center">
            <li class="breadcrumb-item"><a class="text-decoration-none" href="./index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">contact</li>
        </ol>
    </nav>

    <div class="d-flex flex-column gap-3 account-form mx-auto mt-5">


        <form class="form" action="index.php?page=ContactController" method="post">
            <div class="form-items">

                <div class="mb-3">

                    <label class="form-label required-label" for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php if (isset($_SESSION['user'])) {echo $_SESSION['user']->getName();} ?>  ">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" value="<?php if (isset($_SESSION['user'])) {echo $_SESSION['user']->getEmail();} ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label required-label" for="phone">Phone</label>
                    <input name="phone" class="form-control" id="phone" value="<?php if (isset($_SESSION['user'])){echo $_SESSION['user']->getPhone();} ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label required-label" for="subject">subject</label>
                    <input type="text" class="form-control" id="subject" name="subject">
                </div>
                <div class="mb-3">
                    <label class="form-label required-label" for="message">message</label>
                    <textarea class="form-control" id="message" name="message"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</div>
</div>

<?php include_once __DIR__ . "/layouts/footer.php"; ?>
</body>

</html>