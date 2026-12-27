import { FaBookOpen, FaCalendarDays, FaChartSimple, FaGraduationCap } from "react-icons/fa6";
import { LuBookOpen, LuGraduationCap } from "react-icons/lu";

// What the login pages show for this portal. The layout itself is the same in
// both projects: modules/auth/components/AuthLayout.jsx.
export default {
    portal: "Student Portal",
    Mark: FaGraduationCap,
    // Import the photo and name it here. Until then there is a plain colour.
    photo: null,
    // Whether the photo is dark, for the colour of the text on it.
    isDark: false,
    // The second word of each line is bold, the first of them in the theme colour.
    heading: [
        ["Your", "Education"],
        ["Our", "Priority"],
    ],
    text: "Access your academic portal to stay connected with your institution.",
    features: [
        { Icon: FaBookOpen, label: "Online Learning" },
        { Icon: FaCalendarDays, label: "Track Progress" },
        { Icon: FaChartSimple, label: "Achieve More" },
    ],
    outlines: [LuBookOpen, LuGraduationCap],
};
