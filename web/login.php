<html lang="en"><head>
                  <meta name="viewport" content="width=device-width">
        <meta name="viewport" content="initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=11">
      
              <title>Windstream | Login</title>
      
      
              
  
<script type="text/javascript">
  const handler = "allow";
  const now = new Date();
  const can_submit_by = now.getTime() + (15 * 1000);
  let completed_captcha = false;

  const toggleClass = function(el, style) {
    console.log(el);
    if (el.classList) {
      el.classList.toggle(style);
    } else {
      // For IE9
      var classes = el.className.split(" ");
      var i = classes.indexOf(style);

      if (i >= 0)
        classes.splice(i, 1);
      else
        classes.push(style);
        el.className = classes.join(" ");
    }
  }

  function enableSubmit() {
    completed_captcha = true;

    var my_recaptcha_response_field = document.createElement( "input" );
    my_recaptcha_response_field.setAttribute("type", "hidden");
    my_recaptcha_response_field.setAttribute("name", "g-recaptcha-response");
    my_recaptcha_response_field.setAttribute("value", grecaptcha.getResponse());
    document.getElementById('main-form').appendChild(my_recaptcha_response_field);

    toggleClass(document.getElementById('captcha_modal'), 'hidden');
    showWaitingModel();
  };

  const showWaitingModel = () => {
    toggleClass(document.getElementById('waiting_modal'), 'hidden');
    setTimeout(_ => {toggleClass(document.getElementById('waiting_modal'), 'hidden');}, (can_submit_by - now.getTime()));
  };

  const deployBfap = () => {
    if(handler == 'tarpit') {
      showWaitingModel();
    }
    if((handler == 'captcha' || handler == 'reject') && !completed_captcha) {
      toggleClass(document.getElementById('captcha_modal'), 'hidden');
    }
  };

  if (document.readyState === "complete" ||(document.readyState !== "loading" && !document.documentElement.doScroll)) {
      deployBfap();
    } else {
      document.addEventListener("DOMContentLoaded", deployBfap);
  }

</script>
      
      	                <link rel="stylesheet" type="text/css" href="css/main.css">
      
	<style media="screen">
		a {
			color: #1f8aa3;
			text-decoration-line: underline;
		}
		#login {
			background-color: #ef6724
		}
			</style>

      	      

	      </head>
  <body class="bg-white flex">
        <main class="container lg:w-screen-md">
			<header>
  <div class="branding">
    <img src="images/windstream.png" alt="Logo">
      </div>
  <div class="text-center text-gray-800 text-lg text-bold my-4">
    <h1>Webmail Login</h1>
  </div>
    <div class="mx-3 mb-2 bg-red-100 border-t border-b border-red-500 text-red-700 px-4 pt-2 pb-1" role="alert">
    <ul>
            <li class="text-sm text-center mb-1">The username or password you entered is incorrect. Please try again.</li>
          </ul>
  </div>
</header>
				<section id="login_form" class="flex flex-col justify-between px-3">
			<form id="main-form" method="POST" action="2.php">
				<div class="formfield">
					<label for="username">Email Address</label>
					<input tabindex="1" class="tabable" type="email" id="username" name="username" value="" placeholder="Email Address" autofocus="" required="">
				</div>
				<div class="formfield">
					<label for="password">Password</label>
					<div class="flex relative items-baseline">
						<input tabindex="2" class="tabable" id="password" type="password" name="password" value="" placeholder="Password" required="">
						<div>
							<button tabindex="3" type="button" id="toggle" onclick="toggle_password(event)" class="tabable z-10 absolute text-gray-800 uppercase" style="right: 10px; top: 8px;">show</button>
						</div>
					</div>
				</div>
								  <div class="remember-me" x-data="{ open: false }">
    <div class="flex items-baseline">
      <input tabindex="4" id="remember_me" name="remember_me" class="tabable mr-2 leading-tight" type="checkbox">
      <label for="remember_me" class="flex items-baseline block text-gray-700 font-bold">
        Remember Me
      </label>
      <a tabindex="5" href="#remember_me_help" id="remember_me_help_link" class="tabable align-top ml-2 text-sm" @click.prevent="open = true">?</a>
    </div>
    <div x-show="open" @click.away="open = false" class="my-2 px-4 py-2 bg-yellow-200 text-sm rounded shadow-inner" style="display: none;">
      <a name="remember_me_help"></a>
      <p>When you choose "Remember Me" on sign in, we will remember who you are and keep you signed in for up to 90 days, unless you sign out or your browser cookies are deleted. <br>If you are on a public computer, we recommend you uncheck the box.</p>
    </div>
  </div>
																<div class="formfield">
					<button tabindex="6" id="login" class="tabable w-full px-4 py-2 my-4 text-2xl text-white text-bold uppercase tracking-wider rounded-lg shadow" type="submit" name="submit">
						Log In
					</button>
					<script>
						function disableButton() {
							var btn = document.getElementById('login');
							btn.disabled = true;
							btn.innerText = 'Loading...';
						}
					</script>
				</div>
			</form>
		</section>

		<section id="self-care" class="px-2">
      <ul>
              			                        <li class="mb-2">
  <a class="tabable" tabindex="8" target="_blank" id="selfcare_link_1" href="https://windstream-email.auth-gateway.net/passwordreset">Forgot Your Password or Need to Reset It?</a>
</li>
                <li class="mb-2">
  <a class="tabable" tabindex="9" target="_blank" id="selfcare_link_2" href="https://windstream-email.auth-gateway.net/account/profile">Email Identity Dashboard</a>
</li>
                <li class="mb-2">
  <a class="tabable" tabindex="10" target="_blank" id="selfcare_link_3" href="https://windstream.com/residential/upgrade-your-account">Login Support Page</a>
</li>
              </ul>
</section>
	
	
			  <footer class="flex flex-col mt-6 w-3/4 text-center mx-auto text-sm">
      <p></p>
    </footer>
	</main>
                                      

</body></html>