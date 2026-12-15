// Simple Java program to calculate total and average marks.
public class GradeCalculator {
    public static void main(String[] args) {
        int[] marks = {82, 76, 90, 88, 74};
        int total = 0;

        for (int i = 0; i < marks.length; i++) {
            total += marks[i];
        }

        double average = (double) total / marks.length;
        System.out.println("Total Marks: " + total);
        System.out.println("Average: " + average);
    }
}
