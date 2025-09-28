// Fix: Added full content for types.ts
export interface ChatMessage {
  id: string;
  text: string;
  sender: 'user' | 'bot';
  isLoading?: boolean;
  suggestions?: string[];
}

export interface Activity {
    id: string;
    name: string;
    keyActors: string;
    historicalBudget: string;
    optimalBudget: string;
    financeSources: string;
}

export interface OutcomePlan {
    outcome: string;
    activities: Activity[];
}

export interface PlanningData {
    outcomes: OutcomePlan[];
}

export interface SituationAnalysis {
  userName: string;
  email: string;
  country: string;
  organization: string;
  siteDescription: string;
  naturalAssets: string[];
  ecosystemServices: string[];
  outcomes: string[];
  threats: string[];
  stakeholders: string[];
}
