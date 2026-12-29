(function ($) {
    "use strict";
    var _debug = true;
    var NAVIGATOR = { COLLAPSED: "COLLAPSED", EXPANDED: "EXPANDED", STATE: "EXPANDED" };
    
    // Contact
    var contact = function (channel, phone, email, subject, body) {
        var channel = channel != "" ? channel : "";
        var phone = phone != "" ? phone : "";
        var email = email != "" ? email : "";
        var subject = subject != "" ? subject : "";
        var body = body != "" ? body : "";

        if (_debug) {
            console.log(
                "CONTACT:",
                channel + "|" + phone + "|" + email + "|" + subject + "|" + body
            );
        }

        if (channel == "email") {
            document.location.href =
                "mailto:" + email + "?subject=" + subject + "&body=" + body;
        } else if (channel == "whatsapp") {
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                if (_debug) { console.log("https://wa.me/" + phone + "/?text=" + body + "&");}
                window.open("https://wa.me/" + phone + "/?text=" + body + "&");
            } else {
                if (_debug) { console.log("https://web.whatsapp.com/send?phone=" + phone + "&text=" + body +"&");}
                window.open("https://web.whatsapp.com/send?phone=" + phone + "&text=" + body +"&");
            }
        } else if (channel == "phone") {
            document.location.href = "tel:" + phone;
        }
    };

    // Smooth scrolling using jQuery easing
    $('a.js-scroll-trigger[href*="#"]:not([href="#"])').click(function () {
        if (_debug) console.log("Anclas del menu listas");
        if (location.pathname.replace(/^\//, "") == this.pathname.replace(/^\//, "") && location.hostname == this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $("[name=" + this.hash.slice(1) + "]");
            if (target.length) {
                $("html, body").animate(
                    {
                        scrollTop: target.offset().top - 55
                    },
                    1000,
                    "easeInOutExpo"
                );
                return false;
            }
        }
    });

    // Closes responsive menu when a scroll trigger link is clicked
    $(".js-scroll-trigger").click(function () {
        $(".navbar-collapse").collapse("hide");
    });

    // Collapse Navbar
    var navbarCollapse = function () {
        var section = $("body").attr("id");
        var scroll_position = $(".navbar").offset().top;
        if (scroll_position <= 35) {
            if (NAVIGATOR.STATE != NAVIGATOR.EXPANDED) {
                if (_debug) console.log("EXPANDED");
                NAVIGATOR.STATE = NAVIGATOR.EXPANDED;
                $("body").removeClass("glued");
            }
        } else {
            if (NAVIGATOR.STATE != NAVIGATOR.COLLAPSED) {
                if (_debug) console.log("COLLAPSED");
                NAVIGATOR.STATE = NAVIGATOR.COLLAPSED;
                $("body").addClass("glued");
            }
        }
        if (_debug) console.log("Cambia menu ?");
    };

    var eventHandler = function (event, selector) {
        event.stopPropagation();
        event.preventDefault();
        if (event.type === "touchend") selector.off("click");
    };

    var resize_height = function (element, operator, valor) {
        var window_height = $(window).outerHeight();
        if (operator != "" && valor != "") {
            if (operator == "less") {
                var return_height = window_height - valor;
            } else {
                var return_height = window_height + valor;
            }
        } else {
            var return_height = window_height;
        }
        $(element).css({height: return_height + "px"});

        if (_debug) console.log("Resize Height:", element + "|" + operator + "|" + valor);
    };

    var scrollTop = function (target, callback) {
        var offset = $(target).offset().top;
        $("html, body").animate(
            {
                scrollTop: offset
            },
            750,
            "swing",
            callback
        );
    };

	$('#backToTop').click(function () {
        $("html, body").animate(
            {
                scrollTop: 55
            },
            1000,
            "easeInOutExpo"
        );
    });

    var popUp = function (url, ancho, alto, id, extras) {
        if (navigator.userAgent.indexOf("Mac") > 0) {
            ancho = parseInt(ancho) + 15;
            alto = parseInt(alto) + 15;
        }
        var left = (screen.availWidth - ancho) / 2;
        var top = (screen.availHeight - alto) / 2;
        if (extras != "") {
            extras = "," + extras;
        }
        var ventana = window.open(url, id, "width=" + ancho + ",height=" + alto + ",left=" + left + ",top=" + top + ",screenX=" + left + ",screenY=" + top + extras);
        var bloqueado = "AVISO:\n\nPara ver este contenido es necesario que desactive\nel Bloqueo de Ventanas para este Sitio.";
        if (ventana == null || typeof ventana.document == "undefined") {
            alert(bloqueado);
        } else {
            return ventana;
        }
    };

    var share = function (channel, url, title, image, hashtags, summary, email, email_subject, email_body, whatsapp_body, source) {
        var image = image != "" ? image : "../js/share.png";
        var title = title != "" ? title : "";
        var hashtags = hashtags != "" ? hashtags : "";
        var summary = summary != "" ? summary : "";
        var email = email != "" ? email : "";
        var email_subject = email_subject != "" ? email_subject : "Información de interes";
        var email_body = email_body != "" ? email_body : "Para ver el contenido haga clic en la siguiente URL:";
        var whatsapp_body = whatsapp_body != "" ? whatsapp_body : "Comercios Productos y Servicios:";
        var source = source != "" ? source : "";

        if (_debug) console.log("channel:", channel);
        if (_debug) console.log("url:", url);
        if (_debug) console.log("image:", image);
        if (_debug) console.log("title:", title);
        if (_debug) console.log("hashtags:", hashtags);
        if (_debug) console.log("summary:", summary);
        if (_debug) console.log("email:", email);
        if (_debug) console.log("email_subject:", email_subject);
        if (_debug) console.log("email_body:", email_body);
        if (_debug) console.log("whatsapp_body:", whatsapp_body);
        if (_debug) console.log("source:", source);

        if (url != "") {
            if (channel == "facebook") {
                popUp(
                    "https://www.facebook.com/sharer/sharer.php?kid_directed_site=0&sdk=joey&u=" + url + "&display=popup&ref=plugin&src=share_button&",
                    "500",
                    "400",
                    "pop_facebook",
                    "toolbar=no,menubar=no,status=no,scrollbars=yes,resizable=no,location=no,left=250,top=70"
                );
            } else if (channel == "twitter") {
                popUp(
                    "http://twitter.com/share?original_referer=" + url + "&text=" + title + "&",
                    "500",
                    "400",
                    "pop_facebook",
                    "toolbar=no,menubar=no,status=no,scrollbars=yes,resizable=no,location=no,left=250,top=70"
                );
            } else if (channel == "pinterest") {
                popUp(
                    "http://www.pinterest.com/pin/create/button/?url=" + url + "&media=" + image + "&description=" + title + "&",
                    "750",
                    "400",
                    "pop_pinterest",
                    "toolbar=no,menubar=no,status=no,scrollbars=yes,resizable=no,location=no,left=250,top=70"
                );
            } else if (channel == "linkedin") {
                popUp(
                    "https://www.linkedin.com/shareArticle?mini=true&url=" + url + "&title=" + title + "&source=" + source + "&",
                    "750",
                    "400",
                    "pop_linkedin",
                    "toolbar=no,menubar=no,status=no,scrollbars=yes,resizable=no,location=no,left=250,top=70"
                );
            } else if (channel == "google-plus") {
                popUp(
                    "https://plus.google.com/share?url=" + url + "&title=" + title + "&",
                    "400",
                    "570",
                    "pop_google_plus",
                    "toolbar=no,menubar=no,status=no,scrollbars=yes,resizable=no,location=no,left=250,top=70"
                );
            } else if (channel == "email") {
                document.location.href = "mailto:" + email + "?subject=" + email_subject + "&body=" + email_body + " " + url;
            } else if (channel == "whatsapp") {
                // if (_debug) console.log(whatsapp_body);
                if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                    window.open("https://api.whatsapp.com/send?text=" + url + "&");
                } else {
                    window.open("https://web.whatsapp.com/send?l=en&text=" + url + "&");
                }
            }
        }
    };

    $("#back-top a").on("click", function () {
        console.log('top');
        $("body,html").animate({scrollTop: 0,},800);
        return false;
    });

    $("#back-top").fadeOut(0);

    function evalBackToTop(){
        var scroll = $(window).scrollTop();
        if (scroll < 60) {
            $("#back-top").fadeOut(500);
        } else {
            $("#back-top").fadeIn(500);
        }
    }
    

    

    // Load Callbacks
    var _load = function () {
        if (_debug) {console.log("INICIA: _load");}

        // Collapse now if page is not at top
        navbarCollapse();

        // Social
        $(document)
            .on("touchend mouseenter", ".social", function () {
                $(this).find(".social-buttons").toggleClass("open");
                return false;
            })
            .on("mouseleave", ".social", function () {
                $(this).find(".social-buttons").toggleClass("open");
                return false;
            });

        // Share
        $(".share").on("touchend click", function (event) {
            eventHandler(event, $(this));
            var data_channel = $(this).attr("data-channel");
            var data_url = $(this).attr("data-url");
            var data_title = $(this).attr("data-title");
            var data_summary = $(this).attr("data-summary");
            var data_image = $(this).attr("data-image");
            var data_hashtags = $(this).attr("data-hashtags");
            var data_email = $(this).attr("data-email");
            var data_email_subject = $(this).attr("data-email-subject");
            var data_email_body = $(this).attr("data-email-body");
            var data_whatsapp_body = $(this).attr("data-whatsapp-body");
            var data_source = $(this).attr("data-source");
            share(data_channel, data_url, data_title, data_image, data_hashtags, data_summary, data_email, data_email_subject, data_email_body, data_whatsapp_body, data_source);
        });        

        $(".dropdown-toggle").on("touchend click", function (event) {
            var data_url = $(this).attr("data-url");
            if (data_url != undefined) {
                window.location = data_url;
            }
        });

        $(".contactAction").on("touchend click", function (event) {
            eventHandler(event, $(this));
            var channel = $(this).attr("data-channel");
            var phone = $(this).attr("data-phone");
            var email = $(this).attr("data-email");
            var subject = $(this).attr("data-subject");
            var body = $(this).attr("data-body");
            contact(channel, phone, email, subject, body);
        });
    };

    // Scroll Callbacks
    var _scroll = function () {
        // Collapse the navbar when page is scrolled
        navbarCollapse();
        // console.log("??????????:", $(".navbar").offset().top);
        evalBackToTop();
    };

    // On Load
    $(window).on("load", function () {
        if (_debug) {console.log("Init - Loader");}
        _load();
    });

    // window On Resize
    $(window).on("resize", function () {
        _load();
    });

    // On Scroll
    $(window).on("scroll", function () {
        _scroll();
    });

})(jQuery); // End
