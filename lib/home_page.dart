import 'package:flutter/material.dart';

// import หน้าอื่น
import 'booking_list.dart';
import 'login_admin.dart';
import 'Login.dart';

class HomePage extends StatelessWidget {
  const HomePage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color.fromARGB(255, 137, 127, 225),

      //////////////////////////////////////////////////
      // ✅ ต้องอยู่ใน Scaffold เท่านั้น
      //////////////////////////////////////////////////
      drawer: Drawer(
        child: ListView(
          padding: EdgeInsets.zero,
          children: [

            const UserAccountsDrawerHeader(
              accountName: Text(''),
              accountEmail: Text(''),
              currentAccountPicture: CircleAvatar(
                backgroundColor: Colors.white,
                child: Icon(Icons.person, size: 40, color: Colors.black),
              ),
              decoration: BoxDecoration(
                color: Color.fromARGB(255, 129, 90, 192),
              ),
            ),

            ListTile(
              leading: const Icon(Icons.home),
              title: const Text('หน้าแรก'),
              onTap: () {
                Navigator.pop(context);
              },
            ),

            ListTile(
              leading: const Icon(Icons.login),
              title: const Text('เข้าสู่ระบบ'),
              onTap: () {
                Navigator.pop(context);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const LoginPage()),
                );
              },
            ),

            ListTile(
              leading: const Icon(Icons.meeting_room),
              title: const Text('ห้องประชุม'),
              onTap: () {
                Navigator.pop(context);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const BookingList()),
                );
              },
            ),

            ListTile(
              leading: const Icon(Icons.list_alt),
              title: const Text('ข้อมูลการจอง'),
              onTap: () {
                Navigator.pop(context);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const BookingList()),
                );
              },
            ),

            ListTile(
              leading: const Icon(Icons.admin_panel_settings),
              title: const Text('Admin'),
              onTap: () {
                Navigator.pop(context);
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (_) => const LoginAdmin()),
                );
              },
            ),

            const Divider(),

            ListTile(
              leading: const Icon(Icons.logout),
              title: const Text('ออกจากระบบ'),
              onTap: () {
                Navigator.pushAndRemoveUntil(
                  context,
                  MaterialPageRoute(builder: (_) => const HomePage()),
                  (route) => false,
                );
              },
            ),
          ],
        ),
      ),

      //////////////////////////////////////////////////
      // APPBAR
      //////////////////////////////////////////////////
      appBar: AppBar(
        title: const Text('หน้าแรก'),
        backgroundColor: const Color.fromARGB(255, 129, 90, 192),
        foregroundColor: Colors.white,
      ),

      //////////////////////////////////////////////////
      // BODY
      //////////////////////////////////////////////////
      body: const Center(
        child: Text(
          'ยินดีต้อนรับเข้าสู่ระบบ',
          style: TextStyle(fontSize: 20),
        ),
      ),
    );
  }
}