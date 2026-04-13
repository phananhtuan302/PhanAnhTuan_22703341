/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package guijava;

import java.io.IOException;
import java.net.HttpURLConnection;
import java.net.MalformedURLException;
import java.net.URL;
import org.apache.commons.io.IOUtils;
import org.json.JSONArray;
import org.json.JSONException;

/**
 *
 * @author lekie
 */
public class api {
    public JSONArray docapi() {
        try {
            String url = "http://localhost/22703341_PhanAnhTuan/PhanAnhTuan_taoapi/xem.php";
            JSONArray list = new JSONArray(IOUtils.toString(new URL(url), "UTF-8"));
            return list;
        } catch(IOException | JSONException e) {
            throw new ExceptionInInitializerError("Loi");
        }

    }
    
    public void guiurl(String url) {
        try {
            URL baseurl = new URL(url);
            HttpURLConnection conn = (HttpURLConnection) baseurl.openConnection();
            conn.setRequestMethod("GET");
            conn.getResponseCode();
        } catch(IOException e) {
            throw new ExceptionInInitializerError("Loi");
        }
    }
}