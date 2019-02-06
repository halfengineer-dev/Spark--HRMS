</div>
</div>
</div>



	<script src="js/jquery-2.1.1.min.js" type="text/javascript"></script>
	<script src="js/bootstrap.min.js" type="text/javascript"></script>
	 <!-- Morris -->
    <script src="js/raphael-2.1.0.min.js"></script>
    <script src="js/morris.js"></script>
   
    <!-- Morris demo data-->
  
	
	
	<script>
	$(document).ready(function(){
		
	    $( "#step3" ).on( "click", function() {
	        $( "#app" ).toggleClass( "nav-collapsed-min");
	      });
	    $( ".menu-button a i" ).on( "click", function() {
	        $( "#app" ).toggleClass( "on-canvas");
	      });

		
	    $( ".nav-left li.settings a" ).on( "click", function() {
	        $("#settings").toggle(400);
	      });
	   
	
	    Morris.Area({
	        element: 'morris-area-chart',
	        data: [{ period: '2010 Q1', iphone: 2666, ipad: null, itouch: 2647 },
	            { period: '2010 Q2', iphone: 2778, ipad: 2294, itouch: 2441 },
	            { period: '2010 Q3', iphone: 4912, ipad: 1969, itouch: 2501 },
	            { period: '2010 Q4', iphone: 3767, ipad: 3597, itouch: 5689 },
	            { period: '2011 Q1', iphone: 6810, ipad: 1914, itouch: 2293 },
	            { period: '2011 Q2', iphone: 5670, ipad: 4293, itouch: 1881 },
	            { period: '2011 Q3', iphone: 4820, ipad: 3795, itouch: 1588 },
	            { period: '2011 Q4', iphone: 15073, ipad: 5967, itouch: 5175 },
	            { period: '2012 Q1', iphone: 10687, ipad: 4460, itouch: 2028 },
	            { period: '2012 Q2', iphone: 8432, ipad: 5713, itouch: 1791 } ],
	        xkey: 'period',
	        ykeys: ['iphone', 'ipad', 'itouch'],
	        labels: ['iPhone', 'iPad', 'iPod Touch'],
	        pointSize: 2,
	        hideHover: 'auto',
	        resize: true,
	        lineColors: ['#87d6c6', '#54cdb4','#29B7D3'],
	        lineWidth:2,
	        pointSize:1,
	    });


	    Morris.Donut({
	        element: 'morris-donut-chart',
	        data: [{ label: "Download Sales", value: 12 },
	            { label: "In-Store Sales", value: 30 },
	            { label: "Mail-Order Sales", value: 20 },
	            { label: "online Sales", value: 12 } ],
	        resize: true,
	        pointSize: 2,
	        colors: ['#3CBC8D', '#29B7D3', '#FAC552','#E9422E'],    //  red  , green , yellow, blue   // blue, green, yellow, red 
	    });
		
	});


	

</script>
</body>
</html>