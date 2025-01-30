<!DOCTYPE html>
<html>
  <head>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <meta charset="utf-8" />
    <title>Map</title>
    <style>
      /* Set the height of the map div to fill the whole screen */
      #map {
        height: 100vh;
      }
    </style>
  </head>
  <body>
    <!-- Create a form for user input -->
    <form onsubmit="showMap(); return false;">
      <label for="location">Enter your location:</label>
      <input type="text" id="location" />
      <input type="submit" value="Submit" />
    </form>
    <!-- Create a div to hold the map -->
    <div id="map"></div>
    <script
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241447.24553087694!2d72.56806568037192!3d18.99268199993144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7ce5c810004ab%3A0x44cbe348c592be1a!2sBharat%20Ratna%20Dr.%20Babasaheb%20Ambedekar%20Memorial%20Hospital!5e0!3m2!1sen!2sin!4v1680792889295!5m2!1sen!2sin"
      async
      defer
    ></script>
    <script>
      let map;

      function initMap() {
        // Initialize the map
        map = new google.maps.Map(document.getElementById("map"), {
          center: { lat: -34.397, lng: 150.644 },
          zoom: 8,
        });
      }

      function showMap() {
        // Get the user's location from the input field
        const location = document.getElementById("location").value;

        // Use the Geocoding API to get the latitude and longitude of the location
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({ address: location }, (results, status) => {
          if (status === "OK") {
            // Center the map on the user's location
            map.setCenter(results[0].geometry.location);
            // Add a marker at the user's location
            new google.maps.Marker({
              map: map,
              position: results[0].geometry.location,
            });
          } else {
            alert("Geocode was not successful for the following reason: " + status);
          }
        });
      }
    </script>
  </body>
</html>
