package com.geotracker.app;

import android.Manifest;
import android.annotation.SuppressLint;
import android.content.Context;
import android.content.pm.PackageManager;
import android.location.Location;
import android.location.LocationListener;
import android.location.LocationManager;
import android.os.Bundle;
import android.provider.Settings;
import android.widget.TextView;
import android.widget.Toast;

import androidx.annotation.NonNull;
import androidx.appcompat.app.AppCompatActivity;
import androidx.core.app.ActivityCompat;

import com.android.volley.Request;
import com.android.volley.RequestQueue;
import com.android.volley.toolbox.StringRequest;
import com.android.volley.toolbox.Volley;

import java.text.SimpleDateFormat;
import java.util.Date;
import java.util.HashMap;
import java.util.Locale;
import java.util.Map;

public class MainActivity extends AppCompatActivity {

    // ── Constantes ────────────────────────────────────────────────
    private static final int PERMISSION_REQUEST_CODE = 100;
    private static final long MIN_TIME_MS    = 30000;  // 30 secondes
    private static final float MIN_DISTANCE_M = 10f;   // 10 mètres

    // ── URL du serveur — remplace par ton IP locale ───────────────
    private static final String SERVER_URL =
            "http://10.0.2.2/geoloc/save_location.php";

    // ── Vues ──────────────────────────────────────────────────────
    private TextView tvLatitude, tvLongitude, tvAltitude;
    private TextView tvPrecision, tvDeviceId, tvDateTime, tvStatus;

    // ── Services ──────────────────────────────────────────────────
    private LocationManager locationManager;
    private RequestQueue requestQueue;
    private String deviceId;

    // ── Listener GPS ──────────────────────────────────────────────
    private final LocationListener locationListener = new LocationListener() {

        @Override
        public void onLocationChanged(@NonNull Location location) {
            double latitude   = location.getLatitude();
            double longitude  = location.getLongitude();
            double altitude   = location.getAltitude();
            float  precision  = location.getAccuracy();

            // Formatage de la date
            SimpleDateFormat sdf = new SimpleDateFormat(
                    "yyyy-MM-dd HH:mm:ss", Locale.getDefault());
            String capturedAt = sdf.format(new Date());

            // Mise à jour de l'interface
            tvLatitude.setText("Latitude : " + latitude);
            tvLongitude.setText("Longitude : " + longitude);
            tvAltitude.setText("Altitude : " + altitude + " m");
            tvPrecision.setText("Précision : " + precision + " m");
            tvDeviceId.setText("ID Appareil : " + deviceId);
            tvDateTime.setText("Dernière capture : " + capturedAt);
            tvStatus.setText("📡 Envoi en cours...");

            // Envoi au serveur
            sendLocationToServer(latitude, longitude, capturedAt, precision);
        }

        @Override
        public void onProviderEnabled(@NonNull String provider) {
            Toast.makeText(MainActivity.this,
                    "GPS activé : " + provider,
                    Toast.LENGTH_SHORT).show();
        }

        @Override
        public void onProviderDisabled(@NonNull String provider) {
            Toast.makeText(MainActivity.this,
                    "GPS désactivé : " + provider,
                    Toast.LENGTH_SHORT).show();
        }
    };

    // ── onCreate ──────────────────────────────────────────────────
    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);
        setContentView(R.layout.activity_main);

        // Initialisation des vues
        tvLatitude  = findViewById(R.id.tvLatitude);
        tvLongitude = findViewById(R.id.tvLongitude);
        tvAltitude  = findViewById(R.id.tvAltitude);
        tvPrecision = findViewById(R.id.tvPrecision);
        tvDeviceId  = findViewById(R.id.tvDeviceId);
        tvDateTime  = findViewById(R.id.tvDateTime);
        tvStatus    = findViewById(R.id.tvStatus);

        // Initialisation Volley
        requestQueue = Volley.newRequestQueue(getApplicationContext());

        // Récupération de l'ID unique de l'appareil
        deviceId = Settings.Secure.getString(
                getContentResolver(),
                Settings.Secure.ANDROID_ID);

        // Initialisation du GPS
        locationManager = (LocationManager)
                getSystemService(Context.LOCATION_SERVICE);

        // Vérification et demande des permissions
        checkAndRequestPermissions();
    }

    // ── Vérification des permissions ──────────────────────────────
    private void checkAndRequestPermissions() {
        if (ActivityCompat.checkSelfPermission(this,
                Manifest.permission.ACCESS_FINE_LOCATION)
                != PackageManager.PERMISSION_GRANTED) {

            ActivityCompat.requestPermissions(this,
                    new String[]{
                            Manifest.permission.ACCESS_FINE_LOCATION,
                            Manifest.permission.ACCESS_COARSE_LOCATION
                    },
                    PERMISSION_REQUEST_CODE);
        } else {
            startLocationUpdates();
        }
    }

    // ── Démarrage du GPS ──────────────────────────────────────────
    @SuppressLint("MissingPermission")
    private void startLocationUpdates() {
        locationManager.requestLocationUpdates(
                LocationManager.GPS_PROVIDER,
                MIN_TIME_MS,
                MIN_DISTANCE_M,
                locationListener
        );
        tvStatus.setText("GPS actif — en attente de position...");
    }

    // ── Envoi des données au serveur ──────────────────────────────
    private void sendLocationToServer(
            final double latitude,
            final double longitude,
            final String capturedAt,
            final float precision) {

        StringRequest request = new StringRequest(
                Request.Method.POST,
                SERVER_URL,
                response -> {
                    // Succès
                    tvStatus.setText("Envoyé : " + capturedAt);
                    Toast.makeText(this, "Position enregistrée !",
                            Toast.LENGTH_SHORT).show();
                },
                error -> {
                    // Erreur
                    tvStatus.setText("Erreur d'envoi au serveur");
                    Toast.makeText(this, "Erreur réseau : " + error.getMessage(),
                            Toast.LENGTH_SHORT).show();
                }
        ) {
            @Override
            protected Map<String, String> getParams() {
                Map<String, String> params = new HashMap<>();
                params.put("latitude",    String.valueOf(latitude));
                params.put("longitude",   String.valueOf(longitude));
                params.put("captured_at", capturedAt);
                params.put("device_id",   deviceId);
                params.put("precision_m", String.valueOf(precision));
                return params;
            }
        };

        requestQueue.add(request);
    }

    // ── Résultat de la demande de permissions ─────────────────────
    @Override
    public void onRequestPermissionsResult(int requestCode,
                                           @NonNull String[] permissions,
                                           @NonNull int[] grantResults) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults);

        if (requestCode == PERMISSION_REQUEST_CODE) {
            if (grantResults.length > 0
                    && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
                startLocationUpdates();
            } else {
                tvStatus.setText("Permission GPS refusée");
                Toast.makeText(this,
                        "Permission GPS nécessaire pour fonctionner",
                        Toast.LENGTH_LONG).show();
            }
        }
    }

    // ── Arrêt du GPS quand l'app se ferme ─────────────────────────
    @Override
    protected void onDestroy() {
        super.onDestroy();
        if (locationManager != null) {
            locationManager.removeUpdates(locationListener);
        }
    }
}