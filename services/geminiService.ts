// Fix: Added full content for services/geminiService.ts
import { GoogleGenAI, Type } from "@google/genai";

// As per guidelines, the API key is sourced from environment variables.
const ai = new GoogleGenAI({ apiKey: process.env.API_KEY! });

/**
 * Generates suggestions for a given category based on project context.
 * @param category - The category for which to generate suggestions (e.g., "Natural Assets").
 * @param context - The project context.
 * @returns A promise that resolves to an array of string suggestions.
 */
export const generateSuggestions = async (
  category: string,
  context: {
    siteDescription: string;
    country: string;
    naturalAssets: string[];
    ecosystemServices: string[];
  }
): Promise<string[]> => {
  const prompt = `Based on the following conservation project context, suggest 5 relevant ${category}.
Context:
- Country: ${context.country}
- Site Description: ${context.siteDescription}
- Natural Assets: ${context.naturalAssets.join(', ') || 'Not specified'}
- Ecosystem Services: ${context.ecosystemServices.join(', ') || 'Not specified'}

Return your response as a JSON array of 5 strings. Example: ["Suggestion 1", "Suggestion 2", "Suggestion 3", "Suggestion 4", "Suggestion 5"]`;

  try {
    const response = await ai.models.generateContent({
      model: "gemini-2.5-flash",
      contents: prompt,
      config: {
        responseMimeType: "application/json",
        responseSchema: {
          type: Type.ARRAY,
          items: {
            type: Type.STRING,
            description: `A relevant ${category}.`
          }
        }
      },
    });

    const jsonString = response.text.trim();
    const suggestions = JSON.parse(jsonString);
    return Array.isArray(suggestions) ? suggestions.slice(0, 5) : [];
  } catch (error) {
    console.error(`Error generating suggestions for ${category}:`, error);
    return [];
  }
};

/**
 * Brainstorms potential activities for a given conservation outcome.
 * @param outcome - The conservation outcome to brainstorm activities for.
 * @param context - The project context.
 * @returns A promise that resolves to an array of string activity names.
 */
export const brainstormActivities = async (
  outcome: string,
  context: {
    siteDescription: string;
    country: string;
    naturalAssets: string[];
    ecosystemServices: string[];
    threats: string[];
    stakeholders: string[];
  }
): Promise<string[]> => {
    const prompt = `For a conservation project, brainstorm 3-5 potential activities to achieve the outcome: "${outcome}".
Consider the following context:
- Country: ${context.country}
- Site Description: ${context.siteDescription}
- Natural Assets: ${context.naturalAssets.join(', ') || 'Not specified'}
- Ecosystem Services: ${context.ecosystemServices.join(', ') || 'Not specified'}
- Threats: ${context.threats.join(', ') || 'Not specified'}
- Stakeholders: ${context.stakeholders.join(', ') || 'Not specified'}

Return your response as a JSON array of strings, where each string is a concise activity name. Example: ["Activity 1", "Activity 2", "Activity 3"]`;

  try {
    const response = await ai.models.generateContent({
      model: "gemini-2.5-flash",
      contents: prompt,
      config: {
        responseMimeType: "application/json",
        responseSchema: {
          type: Type.ARRAY,
          items: {
            type: Type.STRING,
            description: "A concise activity name."
          }
        }
      },
    });

    const jsonString = response.text.trim();
    const activities = JSON.parse(jsonString);
    return Array.isArray(activities) ? activities : [];
  } catch (error) {
    console.error(`Error brainstorming activities for ${outcome}:`, error);
    return [];
  }
};
