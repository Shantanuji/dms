const bcrypt = require('bcryptjs');
const hash = '$2a$10$gFBGevA6WWdNtrkcCS/1y.M5CaFhlbr5AYakKtm8W1gtddyJqyyEy';
console.log('Is password "admin"?', bcrypt.compareSync('admin', hash));
console.log('Is password "admin123"?', bcrypt.compareSync('admin123', hash));
console.log('Is password "password"?', bcrypt.compareSync('password', hash));
console.log('Is password "super_admin"?', bcrypt.compareSync('super_admin', hash));
console.log('Is password "123456"?', bcrypt.compareSync('123456', hash));
