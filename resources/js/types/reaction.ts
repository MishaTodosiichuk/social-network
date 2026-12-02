export type ReactionType = "like" | "dislike" | "sad" | "laugh";

interface ReactionConfig {
    type: ReactionType;
    label: string;
    icon: string;
    activeClass: string;
    activeIconClass: string;
}

export const REACTION_CONFIGS: ReactionConfig[] = [
    {
        type: "like",
        label: "Like",
        icon: "reaction/like",
        activeClass: "bg-red-50 text-red-600 hover:bg-red-100 ring-1 ring-red-200/80",
        activeIconClass: "text-red-600",
    },
    {
        type: "dislike",
        label: "Dislike",
        icon: "reaction/dislike",
        activeClass: "bg-amber-50 text-amber-600 hover:bg-amber-100 ring-1 ring-amber-200/80",
        activeIconClass: "text-amber-600",
    },
    {
        type: "sad",
        label: "Sad",
        icon: "reaction/sad",
        activeClass: "bg-blue-50 text-blue-600 hover:bg-blue-100 ring-1 ring-blue-200/80",
        activeIconClass: "text-blue-600",
    },
    {
        type: "laugh",
        label: "Laugh",
        icon: "reaction/laugh",
        activeClass: "bg-emerald-50 text-emerald-600 hover:bg-emerald-100 ring-1 ring-emerald-200/80",
        activeIconClass: "text-emerald-600",
    },
];
