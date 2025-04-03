<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Register - ViaReview</title>

    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon"/>
    <!-- Custom styles for this template -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/slick-theme.css" rel="stylesheet" type="text/css"/>
    <link href="css/style.css" rel="stylesheet">
    <link href="css/autocomplete.css" rel="stylesheet"/>


    <script type="text/javascript" src="js/jquery-1.12.3.js"></script>
    <script type="text/javascript" src="js/slick.js"></script>
    <script type="text/javascript" src="js/global.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="bglight_blue">

    <?php
    include("header.php");
    ?>

    <div class="container">

        <div class="row">
            <div class="col-sm-5 mt-sm-5">
                <div class="SignupPage__ListWrapper">
                    <a href="/Identity/Account/Login" target="_blank" class="SignupPage__LogoWrapper">
                        <div class="react-aspect-ratio-placeholder" style="max-width: 160px; width: 100%; --aspect-ratio: (2.4615384615384617);">
                            <img src="images/site-logo.svg" alt="Viareview for Business logo" />
                        </div>
                    </a>
                    <div class="ListIconBullets__ListIconWrapper-sc-1tmb0pk-0 gbmBjZ"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8 16.1904C12.4183 16.1904 16 12.6087 16 8.19043C16 3.77215 12.4183 0.19043 8 0.19043C3.58172 0.19043 0 3.77215 0 8.19043C0 12.6087 3.58172 16.1904 8 16.1904ZM7.11187 11.7511L12.7152 5.88091L11.9919 5.19043L7.09524 10.3202L4.70711 7.93211L4 8.63922L7.11187 11.7511Z" fill="#1C1C1C"></path>
                        </svg>
                        <div>
                            <p class="ListIconBullets__ListItemHeading-sc-1tmb0pk-1 fSbhRW">Build credibility with reviews</p>
                            <p class="ListIconBullets__ListItemText-sc-1tmb0pk-2 hLEkxQ">Collect trustworthy reviews on an open, transparent platform millions of consumers use.</p>
                        </div>
                    </div>
                    <div class="ListIconBullets__ListIconWrapper-sc-1tmb0pk-0 gbmBjZ"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8 16.1904C12.4183 16.1904 16 12.6087 16 8.19043C16 3.77215 12.4183 0.19043 8 0.19043C3.58172 0.19043 0 3.77215 0 8.19043C0 12.6087 3.58172 16.1904 8 16.1904ZM7.11187 11.7511L12.7152 5.88091L11.9919 5.19043L7.09524 10.3202L4.70711 7.93211L4 8.63922L7.11187 11.7511Z" fill="#1C1C1C"></path>
                        </svg>
                        <div>
                            <p class="ListIconBullets__ListItemHeading-sc-1tmb0pk-1 fSbhRW">Strengthen your reputation</p>
                            <p class="ListIconBullets__ListItemText-sc-1tmb0pk-2 hLEkxQ">94% of new users that automated review invites increased their TrustScore*</p>
                        </div>
                    </div>
                    <div class="ListIconBullets__ListIconWrapper-sc-1tmb0pk-0 gbmBjZ"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8 16.1904C12.4183 16.1904 16 12.6087 16 8.19043C16 3.77215 12.4183 0.19043 8 0.19043C3.58172 0.19043 0 3.77215 0 8.19043C0 12.6087 3.58172 16.1904 8 16.1904ZM7.11187 11.7511L12.7152 5.88091L11.9919 5.19043L7.09524 10.3202L4.70711 7.93211L4 8.63922L7.11187 11.7511Z" fill="#1C1C1C"></path>
                        </svg>
                        <div>
                            <p class="ListIconBullets__ListItemHeading-sc-1tmb0pk-1 fSbhRW">Grow performance</p>
                            <p class="ListIconBullets__ListItemText-sc-1tmb0pk-2 hLEkxQ">Viareview stars and content are proven to convert at higher rates than those of competitors</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-5 offset-sm-1 mt-sm-5">
                <div class="loginBox Box-signup">

                    <h3>Create a free account</h3>
                    <div>
                        <a class="btn" onclick="window.open('/GoogleLogin/Login', 'maintop', 'width=600,height=400,toolbar=0,location=0,menubar=0');"><img src="images/g-icon.png" width="20" /> Log in with Google</a>
                    </div>
                    <div class="position-relative my-3">
                        <hr />
                        <span class="position-absolute or">or</span>
                    </div>

                    <?php
                    include("config.php");

                    // Fetch categories
                    $categoryQuery = "SELECT * FROM categories";
                    $categoryResult = $conn->query($categoryQuery);
                    ?>

                    <form method="post" action="insert.php">

                        <h5>Sign up with email</h5>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Website" name="Website" type="text" id="Input_Website" required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.Website" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Company name" name="companyname" type="text" id="Input_CompanyName" required/>
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.CompanyName" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="First name" name="firstname" type="text" required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.FirstName" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Last name" name="lastname" type="text" required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.LastName" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Job title" name="jobtittle" type="text" required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.JobTitle" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Work Email" type="email" name="workemail" data-val="true" data-val-email="The Email field is not a valid e-mail address." data-val-required="The Email field is required." required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.Email" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <select class="form-control" id="Input_Country" name="country" required>
                                <option value="">Country</option>
                                <option value="US">United State</option>
                                <option value="CA">Canada</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <select id="category" class="form-control" name="category" required>
                                <option value="">Select Category</option>
                                <?php while ($row = $categoryResult->fetch_assoc()) { ?>
                                    <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                                <?php } ?>
                            </select>
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.Category" data-valmsg-replace="true"></span>
                        </div>

                        <div class="mb-3">
                            <select id="subcategory" class="form-control" name="subcategory" required>
                                <option value="">Select Subcategory</option>
                            </select>
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.SubCategory" data-valmsg-replace="true"></span>
                        </div>

                        <div class="mb-3">
                            <input class="form-control" placeholder="Number" name="number" type="tel" required/>
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.ContactNo" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <select class="form-control" name="annualrevenue" required>
                                <option value="">Annual revenue</option>
                                <option value="2000-10000">2000-10000</option>
                                <option value="10000-20000">10000-20000</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Password" name="password" type="password" data-val="true" data-val-length="The Password must be at least 6 and at max 100 characters long." data-val-length-max="100" data-val-length-min="6" data-val-required="The Password field is required." id="Input_Password" maxlength="100" required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.Password" data-valmsg-replace="true"></span>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" placeholder="Confirm Password" name="confirmpassword" type="password" data-val="true" data-val-equalto="The password and confirmation password do not match." data-val-equalto-other="*.Password" id="Input_ConfirmPassword" required />
                            <span class="text-danger field-validation-valid" data-valmsg-for="Input.ConfirmPassword" data-valmsg-replace="true"></span>
                        </div>

                        <div class="checkbox">
                            <label for="Input_PaidPlan">
                                <input class="form-check-inline me-1" type="checkbox" data-val="true" data-val-required="The PaidPlan field is required." id="Input_PaidPlan" value="true"  required/>
                                I'd like to receive a demo of Viareview's paid plans.
                            </label>
                        </div>

                        <div>
                            <input type="submit" value="Create free account" name="submit" class="btn login" required>
                        </div>

                    </form>


                    <script>
                        $(document).ready(function() {
                            $('#category').change(function() {
                                var category_id = $(this).val();
                                $.ajax({
                                    url: "fetch_subcategories.php",
                                    method: "POST",
                                    data: {
                                        category_id: category_id
                                    },
                                    success: function(data) {
                                        $('#subcategory').html(data);
                                    }
                                });
                            });
                        });
                    </script>

                    <div class="css-1ogaeoo">By submitting this form you accept our <a target="_blank" href="/">Privacy Policy</a> and agree to receive emails or calls from Viareview about our products and services. You may unsubscribe at any time by clicking the unsubscribe link at the bottom of the email or by contacting us at <a target="_blank" href="mailto:support@viareview.com">support@viareview.com</a>. Viareview's calls may be recorded for training and quality purposes.</div>

                    <input name="__RequestVerificationToken" type="hidden" value="CfDJ8A4U_fgUk51ItD6K2jThFprEeJpEVrGH2ZeMETuGWnLwkVOkislX5BJmajooDKl7vr-VakjZI0YgAPjULqRF4PpMx7bCAKeG9_dsKEqSBW09EYIH1ktNTbL-DOk2vLgNhUN3tl4JlbbmJwb29EQ-mWU" /><input name="Input.PaidPlan" type="hidden" value="false" /></form>
                </div>
            </div>

        </div>
    </div>


    <?php
    include("footer.php");
    ?>