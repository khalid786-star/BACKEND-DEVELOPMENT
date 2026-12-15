// Simple Node.js script listing student records without external packages.
const students = [
  { roll: 1, name: "Asha", branch: "CSE" },
  { roll: 2, name: "Ravi", branch: "ECE" },
  { roll: 3, name: "Meena", branch: "CSE" },
];

for (const student of students) {
  console.log(`${student.roll} - ${student.name} (${student.branch})`);
}
