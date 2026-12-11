-- ข้อมูลตั้งต้น (รันหลัง schema — ปลอดภัยถ้ารันซ้ำด้วย ON CONFLICT)

INSERT INTO users (username, password_hash, full_name, email, role)
VALUES (
  'admin',
  '$2y$10$7UrjIBRN3VNHoR3ErvdZ7eGWR2eJYvFMaPP.LQoQ72XIg2.uchx4C',
  'ผู้ดูแลระบบ',
  'admin@hugnursinghome.com',
  'admin'
)
ON CONFLICT (username) DO NOTHING;

INSERT INTO services (title, description, icon, sort_order) VALUES
('ดูแลสุขภาพ', 'ตรวจวัดสัญญาณชีพ วัดความดัน และติดตามอาการทุกวันโดยพยาบาลวิชาชีพ', 'heart', 1),
('กายภาพบำบัด', 'ฟื้นฟูกล้ามเนื้อและการเคลื่อนไหว ตามโปรแกรมเฉพาะบุคคล', 'walk', 2),
('อาหารและโภชนาการ', 'อาหารครบ 5 หมู่ ปรุงสดใหม่ ปรับสูตรตามโรคประจำตัว', 'food', 3),
('กิจกรรมสันทนาการ', 'กิจกรรมกลุ่มเสริมสุขภาพจิต คลายเหงา และสร้างมิตรภาพใหม่', 'group', 4),
('ดูแล 24 ชั่วโมง', 'เจ้าหน้าที่เข้าเวรตลอดคืน พร้อมรับมือเหตุฉุกเฉินทันที', 'clock', 5);

INSERT INTO news (category, title, content, cover_image, event_date, is_published) VALUES
('กิจกรรม', 'กิจกรรมออกกำลังกายยามเช้า', 'ยืดเหยียดและบริหารข้อต่อเบา ๆ ทุกเช้าวันจันทร์ถึงศุกร์',
 '/assets/images/news-cover-exercise-thai.jpg', '2024-05-20', 1),
('กิจกรรม', 'วันสงกรานต์ รดน้ำขอพรผู้สูงอายุ', 'ครอบครัวและเจ้าหน้าที่ร่วมรดน้ำดำหัว สืบสานประเพณีไทย',
 '/assets/images/news-cover-songkran-thai.jpg', '2024-04-13', 1),
('ข่าวสาร', 'ตรวจสุขภาพประจำปีฟรีสำหรับสมาชิก', 'ร่วมกับโรงพยาบาลในพื้นที่ ตรวจเลือดและประเมินสุขภาพ',
 'https://images.pexels.com/photos/4386466/pexels-photo-4386466.jpeg?auto=compress&cs=tinysrgb&w=800', '2024-03-19', 1);
