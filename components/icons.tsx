import React from 'react';

export const FinleyIcon = () => (
    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="40" height="40" rx="20" fill="#22C55E"/>
        <path d="M28.5 25C28.5 25 26.5 29 20 29C13.5 29 11.5 25 11.5 25" stroke="white" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"/>
        <circle cx="15" cy="18" r="2" fill="white"/>
        <circle cx="25" cy="18" r="2" fill="white"/>
    </svg>
);


export const SpinnerIcon = () => (
    <svg
      xmlns="http://www.w3.org/2000/svg"
      width="24"
      height="24"
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="2"
      strokeLinecap="round"
      strokeLinejoin="round"
      className="animate-spin"
    >
      <style>
        {`@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } } .animate-spin { animation: spin 1s linear infinite; }`}
      </style>
      <path d="M21 12a9 9 0 1 1-6.219-8.56" />
    </svg>
);
