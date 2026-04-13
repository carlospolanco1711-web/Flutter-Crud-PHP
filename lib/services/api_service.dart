import 'dart:convert';
import 'package:http/http.dart' as http;

const String baseurl =
    "http://localhost/flutter_crud/"; //Aqui tienes que cambiar a tu ip o url

class ApiService {
  // Obtener usuarios
  static Future<List> getUsers() async {
    var response = await http.get(Uri.parse("${baseurl}get_inf.php"));
    return json.decode(response.body);
  }

  // Insertar usuario
  static Future<Map> insertUser(
    String username,
    String email,
    String password,
  ) async {
    var response = await http.post(
      Uri.parse("${baseurl}insert_user.php"),
      body: {"username": username, "email": email, "password": password},
    );

    return json.decode(response.body);
  }

  // Actualizar usuario
  static Future<Map> updateUser(
    String id,
    String username,
    String email,
  ) async {
    var response = await http.post(
      Uri.parse("${baseurl}update_user.php"),
      body: {"id": id, "username": username, "email": email},
    );

    return json.decode(response.body);
  }

  // Eliminar usuario
  static Future<Map> deleteUser(String id) async {
    var response = await http.post(
      Uri.parse("${baseurl}delete_user.php"),
      body: {"id": id},
    );

    return json.decode(response.body);
  }
}
