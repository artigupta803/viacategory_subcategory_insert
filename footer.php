 <!--  / footer container \ -->
 <footer class="footerCntr">
        <!--  / footer link box \ -->
        <div class="footer__linkBox">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Resources</h4>
                        <ul>
                            <li><a href="/">Write a Review</a></li>
                            <li><a href="/">Support</a></li>
                            <li><a href="/">FAQ</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Company</h4>
                        <ul>
                            <li><a href="/about-us">About Us</a></li>
                            <li><a href="/contact-us">Contact Us</a></li>
                            <li><a href="/">News</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Business Owners</h4>
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li><a href="/">Claim Your Business</a></li>
                            <li><a href="/">Business Support</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Follow us:</h4>

                <ul class="social__icons">
                    <li><a href="" class="fa-brands fa-instagram" rel="nofollow" target="_blank"></a></li>
                    <li><a href="" class="fa-brands fa-facebook" rel="nofollow" target="_blank"></a></li>
                    <li><a href="" class="fa-brands fa-twitter" rel="nofollow" target="_blank"></a></li>
                    <li><a href="" class="fa-brands fa-print" rel="nofollow" target="_blank"></a></li>
                </ul>
                       
                    </div>
                </div>
            </div>
        </div>
        <!--  \ footer link box / -->

        <!--  / footer Copyrights box \ -->
        <div class="footer__copyrightBox">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6 text-sm-start text-center">
                        <p>&copy; 2024 ViaReview.com. All Rights Reserved</p>
                    </div>
                </div>
            </div>
        </div>
        <!--  \ footer Copyrights box / -->
    </footer>
    <!--footer end-->
    
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/site.js?v=4q1jwFhaPaZgr8WAUSrux6hAuh0XDg9kPS3xIVq36I0"></script>
    
<script src="/lib/jquery/dist/jquery.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        var items = "<option value=''>Select</option>";
        $("#Select2").html(items);

        $("#Select1").change(function () {
            var url = '/' + 'GetSubCateogry';
            var ddlSource = "#Select1";
            $.getJSON(url, { CategoryID: $(ddlSource).val() }, function (data) {
                var items = '';
                $("#Select2").empty();
                $.each(data, function (i, subcategory) {
                    items += "<option value='" + subcategory.Value + "'>" + subcategory.Text + "</option>";
                });
                $("#Select2").html(items);
            });
        });
    });
</script>

</body>
</html>