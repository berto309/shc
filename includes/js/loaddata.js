function loaddata()
{
 var show=document.getElementById( "items" );
	
 if(show)
 {
  $.ajax({
  type: 'GET',
  url: '../create/makeShow.php',
  data: {
   show:show,
  },
  success: function (response) {
   // We get the element having id of display_info and put the response inside it
   // $( '#itemAmount' ).val(response);
   alert(response);
  }
  });
 }

}


var ajax = new XMLHttpRequest();
 var method = "GET";
 var url = "../../include/create/makeShow.php";
 var asynchronous = true;

 ajax.open(method, url, asynchronous);
 ajax.send();

 ajax.onreadystatechange = function()
 {
  if (this.readystate==4 && this.status==200) {
    alert(ok);
  }
 }
